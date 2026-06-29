<?php

namespace App\Features\Analytics\Controllers;

use App\Features\Analytics\Contracts\AnalyticsRepositoryInterface;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    protected $repository;

    public function __construct(AnalyticsRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index(): Response
    {
        $stats = $this->repository->getVisitorStats();
        $recentVisitors = $this->repository->getRecentVisitors(50);

        return Inertia::render('Analytics/Pages/Index', [
            'stats' => $stats,
            'recentVisitors' => $recentVisitors
        ]);
    }
}
