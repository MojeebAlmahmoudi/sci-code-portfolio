<?php

namespace App\Features\Blog\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Blog\Contracts\BlogRepositoryInterface;
use App\Features\Blog\Models\BlogPost;

class BlogRepository extends BaseRepository implements BlogRepositoryInterface
{
    public function __construct(BlogPost $model)
    {
        parent::__construct($model);
    }

    public function getPublished()
    {
        return $this->model->where('status', 'published')->latest('published_at')->get();
    }
}
