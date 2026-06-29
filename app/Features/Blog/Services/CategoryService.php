<?php

namespace App\Features\Blog\Services;

use App\Core\Services\BaseService;
use App\Features\Blog\Contracts\CategoryRepositoryInterface;

class CategoryService extends BaseService
{
    public function __construct(CategoryRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
