<?php

namespace App\Features\Blog\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Blog\Contracts\CategoryRepositoryInterface;
use App\Features\Blog\Models\Category;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function getActive()
    {
        return $this->model->where('is_active', true)->orderBy('sort_order')->get();
    }
}
