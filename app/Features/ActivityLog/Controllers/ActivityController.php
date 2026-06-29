<?php

namespace App\Features\ActivityLog\Controllers;

use App\Features\ActivityLog\Contracts\ActivityRepositoryInterface;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ActivityController extends Controller
{
    protected $repository;

    public function __construct(ActivityRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index(): Response
    {
        $activities = $this->repository->getRecentActivities(200);

        return Inertia::render('ActivityLog/Pages/Index', [
            'activities' => $activities
        ]);
    }
}
