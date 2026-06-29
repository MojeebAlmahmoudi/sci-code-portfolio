<?php

namespace App\Features\Timeline\Services;

use App\Core\Services\BaseService;
use App\Features\Timeline\Contracts\TimelineRepositoryInterface;

class TimelineService extends BaseService
{
    public function __construct(TimelineRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
