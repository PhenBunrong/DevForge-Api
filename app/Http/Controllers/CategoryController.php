<?php

namespace App\Http\Controllers;

use App\Presenters\CategoryPresenter;
use App\Repositories\CategoryRepository;

class CategoryController extends AbstractController
{
    public function __construct(protected readonly CategoryRepository $repository)
    {
        $this->repository->setPresenter(CategoryPresenter::class);
    }
}
