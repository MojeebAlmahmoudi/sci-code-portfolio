<?php

namespace App\Features\Blog\Services;

use App\Core\Services\BaseService;
use App\Features\Blog\Contracts\BlogRepositoryInterface;

class BlogService extends BaseService
{
    public function __construct(BlogRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
