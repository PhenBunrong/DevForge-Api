<?php

namespace App\Repositories;

use App\Models\Category;
use App\Validators\CategoryValidator;

class CategoryRepository extends AbstractRepository
{
    protected $model = Category::class;

    protected $fieldSearchable = [
        'name' => 'like',
    ];

    public function model(): string
    {
        return Category::class;
    }

    public function validator(): string
    {
        return CategoryValidator::class;
    }
}
