<?php

namespace App\Features\ActivityLog\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\ActivityLog\Contracts\ActivityRepositoryInterface;
use App\Features\ActivityLog\Models\Activity;

class ActivityRepository extends BaseRepository implements ActivityRepositoryInterface
{
    public function __construct(Activity $model)
    {
        parent::__construct($model);
    }

    public function getRecentActivities(int $limit = 100)
    {
        return $this->model->with('user')->latest('created_at')->limit($limit)->get();
    }
}
