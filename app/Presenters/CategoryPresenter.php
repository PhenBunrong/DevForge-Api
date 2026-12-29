<?php

namespace App\Presenters;

use App\Transformers\CategoryTransformer;
use League\Fractal\TransformerAbstract;

class CategoryPresenter extends BasePresenter
{
    public function getTransformer(): CategoryTransformer|TransformerAbstract
    {
        return new CategoryTransformer;
    }
}
