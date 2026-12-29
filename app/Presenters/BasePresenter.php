<?php

namespace App\Presenters;

use Illuminate\Pagination\Paginator;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\ResourceAbstract;
use Prettus\Repository\Presenter\FractalPresenter;

abstract class BasePresenter extends FractalPresenter
{
    public function __construct()
    {
        parent::__construct();
        $this->resourceKeyCollection = 'data';
        $this->resourceKeyItem = 'data';
    }

    protected function transformPaginator($paginator): ResourceAbstract|Collection
    {
        if ($paginator instanceof Paginator) {
            logs()->info('instanceof Paginator is triggered inside BasePresenter 🚨');
            $collection = $paginator->getCollection();
            $resource = new Collection($collection, $this->getTransformer(), $this->resourceKeyCollection);
            $resource->setPaginator(new IlluminatePaginatorAdapter($paginator));

            return $resource;
        }

        return parent::transformPaginator($paginator);
    }
}
