<?php

namespace App\Features\Services\Services;

use App\Core\Services\BaseService;
use App\Features\Services\Contracts\ServiceRepositoryInterface;

class ServiceService extends BaseService
{
    public function __construct(ServiceRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
