<?php

namespace App\Criteria;

use App\Enums\RequestOperator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Prettus\Repository\Contracts\RepositoryInterface;
use Prettus\Repository\Criteria\RequestCriteria as BaseRequestCriteria;
use Throwable;

class RequestCriteria extends BaseRequestCriteria
{
    /**
     * @param  Builder|Model  $model
     *
     * @throws Throwable
     */
    public function apply($model, RepositoryInterface $repository)
    {
        $fieldsSearchable = $repository->getFieldsSearchable();
        $search = $this->request->input(config('repository.criteria.params.search', 'search'));
        $searchFields = $this->request->input(config('repository.criteria.params.searchFields', 'searchFields'));
        $filter = $this->request->input(config('repository.criteria.params.filter', 'filter'));
        $orderBy = $this->request->input(config('repository.criteria.params.orderBy', 'orderBy'));
        $sortedBy = $this->request->input(config('repository.criteria.params.sortedBy', 'sortedBy'), 'asc');
        $with = $this->request->input(config('repository.criteria.params.with', 'with'));
        $withCount = $this->request->input(config('repository.criteria.params.withCount', 'withCount'));
        $searchJoin = $this->request->input(config('repository.criteria.params.searchJoin', 'searchJoin'), 'and');
        $sortedBy = ! empty($sortedBy) ? $sortedBy : 'asc';

        if ($search && is_array($fieldsSearchable) && count($fieldsSearchable)) {
            $searchFields = is_array($searchFields) || is_null($searchFields) ? $searchFields : $this->parseList($searchFields);
            $searchData = $this->parserSearchData($search);
            $fields = $this->parserFieldsSearch($fieldsSearchable, $searchFields, array_keys($searchData));
            $search = $this->parserSearchValue($search);
            $modelForceAndWhere = strtolower($searchJoin) === 'and';

            $model = $model->where(function (Builder $query) use ($fields, $search, $searchData, $modelForceAndWhere) {
                $isFirstField = true;

                foreach ($fields as $field => $condition) {
                    if (is_numeric($field)) {
                        $field = $condition;
                        $condition = RequestOperator::EQUAL;
                    }

                    $condition = trim(strtolower($condition));
                    $value = $this->resolveSearchValue($field, $condition, $search, $searchData);
                    [$field, $relation] = $this->parseRelationField($field);

                    if ($isFirstField || $modelForceAndWhere) {
                        if (is_null($value)) {
                            continue;
                        }

                        $this->applyPrimarySearchCondition($query, $field, $relation, $condition, $value);
                        $isFirstField = false;
                    } elseif (! is_null($value)) {
                        $this->applySecondarySearchCondition($query, $field, $relation, $condition, $value);
                    }
                }
            });
        }

        if (! empty($orderBy)) {
            $model = $this->resolveOrderBy($model, $orderBy, $sortedBy);
        }

        if (! empty($filter)) {
            if (is_string($filter)) {
                $filter = $this->parseList($filter);
            }

            $model = $model->select($filter);
        }

        if ($with) {
            $model = $model->with($this->parseList($with));
        }

        if ($withCount) {
            $model = $model->withCount($this->parseList($withCount));
        }

        return $model;
    }

    /**
     * @param  string  $search
     */
    protected function parserSearchData($search): array
    {
        $searchData = [];

        if (str_contains($search, ':')) {
            foreach ($this->parseList($search) as $row) {
                if (! str_contains($row, ':')) {
                    continue;
                }

                [$field, $value] = explode(':', $row, 2);
                $searchData[$field] = $value;
            }
        }

        return $searchData;
    }

    private function applyPrimarySearchCondition(Builder $query, string $field, ?string $relation, mixed $condition, mixed $value): void
    {
        $modelTableName = $query->getModel()->getTable();
        $isNotNull = $condition === RequestOperator::NOT_NULL;

        if (! is_null($relation)) {
            $resolvedRelation = $this->resolveRelation($query, $relation);

            if ($resolvedRelation) {
                [$relationInstance, $baseRelation, $subRelation] = $resolvedRelation;

                if ($relationInstance instanceof MorphTo) {
                    $query->whereHasMorphIn($baseRelation, '*', function ($query) use ($subRelation, $field, $condition, $value, $isNotNull) {
                        if ($subRelation) {
                            $this->whereHasIn($query, $subRelation, $field, $condition, $value, $isNotNull);
                        } else {
                            $this->whereHas($condition, $query, $field, $value, $isNotNull);
                        }
                    });
                } else {
                    $this->whereHasIn($query, $relation, $field, $condition, $value, $isNotNull);
                }
            }
        } else {
            if ($condition === RequestOperator::IN) {
                $query->whereIn($modelTableName.'.'.$field, $value);
            } elseif ($condition === RequestOperator::BETWEEN) {
                $query->whereBetween($modelTableName.'.'.$field, $value);
            } elseif ($condition === RequestOperator::NULL) {
                $query->whereNull($field);
            } elseif ($isNotNull && $value !== 'and_or') {
                $query->whereNotNull($field);
            } elseif ($isNotNull && $value === 'and_or') {
                $fields = str_contains($field, ',') ? explode(',', $field) : [$field];

                $query->where(function ($query) use ($fields) {
                    foreach ($fields as $field) {
                        $query->orWhereNotNull($field);
                    }
                });
            } else {
                $query->where($modelTableName.'.'.$field, $condition, $value);
            }
        }
    }

    private function applySecondarySearchCondition(Builder $query, string $field, ?string $relation, mixed $condition, mixed $value): void
    {
        $modelTableName = $query->getModel()->getTable();

        if (! is_null($relation)) {
            $resolvedRelation = $this->resolveRelation($query, $relation);

            if ($resolvedRelation) {
                [$relationInstance, $baseRelation, $subRelation] = $resolvedRelation;

                if ($relationInstance instanceof MorphTo) {
                    $query->orWhereHasMorphIn($baseRelation, '*', function ($query) use ($subRelation, $field, $condition, $value) {
                        if ($subRelation) {
                            $query->orWhereHasIn($subRelation, function ($query) use ($field, $condition, $value) {
                                $this->orWhereHas($query, $condition, $field, $value);
                            });
                        } else {
                            $this->orWhereHas($query, $condition, $field, $value);
                        }
                    });
                } else {
                    $query->orWhereHasIn($relation, function ($query) use ($field, $condition, $value) {
                        $this->orWhereHas($query, $condition, $field, $value);
                    });
                }
            }
        } elseif ($condition === RequestOperator::IN) {
            $query->orWhereIn($modelTableName.'.'.$field, $value);
        } elseif ($condition === RequestOperator::BETWEEN) {
            $query->orWhereBetween($modelTableName.'.'.$field, $value);
        } else {
            $query->orWhere($modelTableName.'.'.$field, $condition, $value);
        }
    }

    private function resolveSearchValue(string $field, string $condition, mixed $search, array $searchData)
    {
        $value = null;
        if (isset($searchData[$field])) {
            $value = $this->isLikeCondition($condition) ? "%$searchData[$field]%" : $searchData[$field];
        }

        if (! is_null($search) && ! in_array($condition, ['in', 'between'])) {
            $value = $this->isLikeCondition($condition) ? "%$search%" : $search;
        }

        if ($condition === RequestOperator::IN) {
            $value = $this->parseInValue($value, $field);
        } elseif ($condition === RequestOperator::BETWEEN) {
            $value = $this->parseBetweenValue($value);
        }

        return $value;
    }

    private function resolveRelation(Builder $query, string $relation): ?array
    {
        $relations = explode('.', $relation);
        $baseRelation = $relations[0];
        $subRelation = $relations[1] ?? null;
        $modelInstance = $query->getModel();

        if (! method_exists($modelInstance, $baseRelation)) {
            return null;
        }

        return [$modelInstance->{$baseRelation}(), $baseRelation, $subRelation];
    }

    private function resolveOrderBy(Builder|Model $model, string|array $orderBy, string $sortedBy): Builder
    {
        $orderBySplit = $this->parseList($orderBy);

        if (count($orderBySplit) > 1) {
            $sortedBySplit = $this->parseList($sortedBy);

            foreach ($orderBySplit as $orderBySplitItemKey => $orderBySplitItem) {
                $sortedBy = $sortedBySplit[$orderBySplitItemKey] ?? $sortedBySplit[0];
                $model = $this->parserFieldsOrderBy($model, $orderBySplitItem, $sortedBy);
            }
        } else {
            $model = $this->parserFieldsOrderBy($model, $orderBySplit[0], $sortedBy);
        }

        return $model;
    }

    private function parseList(string|array $value): array
    {
        return is_array($value) ? $value : explode(';', $value);
    }

    private function parseRelationField(string $field): array
    {
        if (! str_contains($field, '.')) {
            return [$field, null];
        }

        $parts = explode('.', $field);
        $field = array_pop($parts);

        return [$field, implode('.', $parts)];
    }

    private function parseInValue(mixed $value, string $field): ?array
    {
        $value = explode(',', $value);

        if (trim($value[0]) === '' || $field == $value[0]) {
            return null;
        }

        return $value;
    }

    private function parseBetweenValue(mixed $value): ?array
    {
        $value = explode(',', $value ?: '');

        return count($value) < 2 ? null : $value;
    }

    private function isLikeCondition(string $condition): bool
    {
        return $condition === 'like' || $condition === 'ilike';
    }

    private function orWhereHas(Builder $query, mixed $condition, string $field, mixed $value): void
    {
        if ($condition === RequestOperator::IN) {
            $query->whereIn($field, $value);
        } elseif ($condition === RequestOperator::BETWEEN) {
            $query->whereBetween($field, $value);
        } else {
            $query->where($field, $condition, $value);
        }
    }

    private function whereHas(mixed $condition, Builder $query, mixed $field, mixed $value, bool $isNotNull): void
    {
        if ($condition === RequestOperator::IN) {
            $query->whereIn($field, $value);
        } elseif ($condition === RequestOperator::BETWEEN) {
            $query->whereBetween($field, $value);
        } elseif ($condition === RequestOperator::NULL) {
            $query->whereNull($field);
        } elseif ($isNotNull) {
            $query->whereNotNull($field);
        } else {
            $query->where($field, $condition, $value);
        }
    }

    private function whereHasIn(Builder $query, string $subRelation, mixed $field, mixed $condition, mixed $value, bool $isNotNull): void
    {
        $query->whereHasIn($subRelation, function (Builder $query) use ($field, $condition, $value, $isNotNull) {
            $this->whereHas($condition, $query, $field, $value, $isNotNull);
        });
    }
}
