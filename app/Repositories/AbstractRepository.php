<?php

namespace App\Repositories;

use App\Criteria\RequestCriteria;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Prettus\Repository\Contracts\CacheableInterface;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Events\RepositoryEntityDeleted;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Repository\Traits\CacheableRepository;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

abstract class AbstractRepository extends BaseRepository implements CacheableInterface
{
    use CacheableRepository {
        serializeCriteria as protected serializeCriteriaOverride;
    }

    public const int HTTP_BAD_REQUEST = Response::HTTP_BAD_REQUEST;

    public const int HTTP_FORBIDDEN = Response::HTTP_FORBIDDEN;

    /**
     * @throws RepositoryException
     */
    public function boot(): void
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }

    /**
     * @return $this
     *
     * @throws RepositoryException
     */
    public function pushCriteriaIf($condition, $criteria): self
    {
        if ($condition) {
            $this->pushCriteria($criteria);
        }

        return $this;
    }

    /**
     * @throws RepositoryException
     */
    public function makeLazyByIdCollection(
        array $with = [],
        array $withCount = [],
        array $withSum = [],
        int $chunkSize = 500,
    ): LazyCollection {
        $this->applyCriteria();
        $this->applyScope();

        $query = $this->model->with($with)->withCount($withCount);

        foreach ($withSum as $sum) {
            [$relation, $column, $callback] = array_pad($sum, 3, null);

            $query->withSum($callback ? [$relation => $callback] : $relation, $column);
        }

        $results = $query->reorder()->lazyById($chunkSize);

        $this->resetModel();
        $this->resetScope();

        return $results;
    }

    /**
     * Delete an entity in repository by id.
     *
     * @return bool|int|mixed
     *
     * @throws RepositoryException
     * @throws Throwable
     */
    public function delete($id): mixed
    {
        DB::beginTransaction();
        $this->applyScope();

        $temporarySkipPresenter = $this->skipPresenter;
        $this->skipPresenter();

        $model = $this->find($id);
        $originalModel = clone $model;

        $this->skipPresenter($temporarySkipPresenter);
        $this->resetModel();

        if ($model->delete()) {
            event(new RepositoryEntityDeleted($this, $originalModel));

            DB::commit();

            return $this->parserResult($originalModel);
        }

        DB::rollBack();

        return false;
    }
}
