<?php

namespace App\Features\Projects\Repositories;

use App\Core\Enums\Status;
use App\Core\Repositories\BaseRepository;
use App\Features\Projects\Contracts\ProjectRepositoryInterface;
use App\Features\Projects\Models\Project;

class ProjectRepository extends BaseRepository implements ProjectRepositoryInterface
{
    public function __construct(Project $model)
    {
        parent::__construct($model);
    }

    public function getPublished()
    {
        return $this->model->where('status', Status::PUBLISHED)->orderBy('sort_order')->get();
    }
}

