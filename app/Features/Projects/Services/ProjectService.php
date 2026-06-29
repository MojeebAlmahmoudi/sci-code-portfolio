<?php

namespace App\Features\Projects\Services;

use App\Core\Services\BaseService;
use App\Features\Projects\Contracts\ProjectRepositoryInterface;

class ProjectService extends BaseService
{
    public function __construct(ProjectRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
