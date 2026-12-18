<?php

namespace App\Transformers;

use App\Models\Post;
use League\Fractal\TransformerAbstract;

class PostTransformer extends TransformerAbstract
{
    public function transform(Post $model)
    {
        return [
            'id' => (int) $model->id,
            'title' => $model->title,
            'slug' => $model->slug,
            'content' => $model->content,
            'thumbnail' => $model->thumbnail,
            'status' => $model->status,
            'published_at' => $model->published_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
        ];
    }
}
