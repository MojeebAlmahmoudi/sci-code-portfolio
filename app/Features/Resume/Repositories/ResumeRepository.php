<?php

namespace App\Features\Resume\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Resume\Contracts\ResumeRepositoryInterface;
use App\Features\Resume\Models\Resume;

class ResumeRepository extends BaseRepository implements ResumeRepositoryInterface
{
    public function __construct(Resume $model)
    {
        parent::__construct($model);
    }

    public function getActiveResume()
    {
        return $this->model->where('is_active', true)->first();
    }
}
