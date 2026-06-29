<?php

namespace App\Features\Services\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Services\Contracts\ServiceRepositoryInterface;
use App\Features\Services\Models\Service;

class ServiceRepository extends BaseRepository implements ServiceRepositoryInterface
{
    public function __construct(Service $model)
    {
        parent::__construct($model);
    }

    public function getActive()
    {
        return $this->model->where('is_active', true)->orderBy('sort_order')->get();
    }
}
