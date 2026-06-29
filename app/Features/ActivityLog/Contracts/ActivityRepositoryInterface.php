<?php

namespace App\Features\ActivityLog\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface ActivityRepositoryInterface extends RepositoryInterface
{
    public function getRecentActivities(int $limit = 100);
}
