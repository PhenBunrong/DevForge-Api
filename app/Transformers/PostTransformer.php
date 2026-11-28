<?php

namespace App\Transformers;

use League\Fractal\TransformerAbstract;
use App\Models\Post;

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
