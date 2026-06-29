<?php

namespace App\Features\Timeline\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Timeline\Contracts\TimelineRepositoryInterface;
use App\Features\Timeline\Models\Timeline;

class TimelineRepository extends BaseRepository implements TimelineRepositoryInterface
{
    public function __construct(Timeline $model)
    {
        parent::__construct($model);
    }

    public function getActive()
    {
        return $this->model->where('is_active', true)->orderBy('sort_order')->get();
    }
}
