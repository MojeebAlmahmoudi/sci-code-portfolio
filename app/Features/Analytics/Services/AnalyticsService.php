<?php

namespace App\Features\Analytics\Services;

use App\Core\Services\BaseService;
use App\Features\Analytics\Contracts\AnalyticsRepositoryInterface;

class AnalyticsService extends BaseService
{
    public function __construct(AnalyticsRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function logVisit(string $url, ?string $ip, ?string $userAgent, ?string $referer)
    {
        return $this->repository->create([
            'url_visited' => $url,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'referer' => $referer,
            'visited_at' => now(),
        ]);
    }
}
