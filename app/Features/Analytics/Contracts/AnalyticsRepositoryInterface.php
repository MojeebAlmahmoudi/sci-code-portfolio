<?php

namespace App\Features\Analytics\Contracts;

use App\Core\Contracts\RepositoryInterface;

interface AnalyticsRepositoryInterface extends RepositoryInterface
{
    public function getRecentVisitors(int $limit = 100);
    public function getVisitorStats();
}
