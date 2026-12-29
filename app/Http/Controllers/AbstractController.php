<?php

namespace App\Http\Controllers;

use App\Enums\Pagination;
use App\Interfaces\Controllers\AbstractControllerInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;
use Throwable;

abstract class AbstractController extends Controller implements AbstractControllerInterface
{
    protected string $fileKey = 'file';

    protected string $modelName = '';

    /**
     * @throws RepositoryException
     */
    public function index(Request $request): JsonResponse
    {
        $this->limit = $request->integer('limit', 20);
        $method = $request->input('method', Pagination::paginate);

        $this->parserCriteria($request, 'index');

        if ($request->integer('limit') === -1) {
            return $this->respond($this->repository->all());
        }

        if (! in_array($method, Pagination::getPaginates())) {
            $method = Pagination::paginate;
        }

        return $this->respond($this->repository->paginate($this->limit, '*', $method));
    }

    /**
     * @throws ValidatorException
     */
    public function store(Request $request): JsonResponse
    {
        $attributes = $request->all();
        $attributes[$this->fileKey] = null;
        $attributes['fileKey'] = $this->fileKey;
        if ($request->hasFile($this->fileKey)) {
            $attributes[$this->fileKey] = $request->file($this->fileKey);
        }
        $data = $this->repository->create($attributes);

        return $this->respondWithMessage($data, __('message.success.create', ['name' => __('module.'.$this->modelName)]));
    }

    /**
     * @throws RepositoryException
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $this->parserCriteria($request, 'show');

        return $this->respond($this->repository->find($id));
    }

    /**
     * @throws ValidatorException
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $attributes = $request->all();
        $attributes[$this->fileKey] = null;
        $attributes['fileKey'] = $this->fileKey;
        if ($request->hasFile($this->fileKey)) {
            $attributes[$this->fileKey] = $request->file($this->fileKey);
        }
        $data = $this->repository->update($attributes, $id);

        return $this->respondWithMessage($data, __('message.success.update', ['name' => __('module.'.$this->modelName)]));
    }

    /**
     * @throws Throwable
     * @throws RepositoryException
     */
    public function destroy(string $id): JsonResponse
    {
        $data = $this->repository->delete($id);

        return $this->respondWithMessage($data, __('message.success.destroy', ['name' => __('module.'.$this->modelName)]));
    }
}
