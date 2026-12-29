<?php

namespace App\Transformers;

use App\Models\Category;

class CategoryTransformer extends BaseTransformer
{
    public function transform(Category $model): array
    {
        return $this->addTimesHumanReadable($model, $model->toArray());
    }
}
