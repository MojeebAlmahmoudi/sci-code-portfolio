<?php

namespace App\Features\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'projects' => \App\Features\Projects\Models\Project::count(),
            'messages' => \App\Features\Messages\Models\Message::count(),
            'project_requests' => \App\Features\ProjectRequests\Models\ProjectRequest::count(),
            'subscribers' => \App\Features\Newsletter\Models\Subscriber::count(),
        ];

        $recentRequests = \App\Features\ProjectRequests\Models\ProjectRequest::latest()->take(5)->get();
        $recentMessages = \App\Features\Messages\Models\Message::latest()->take(5)->get();

        return Inertia::render('Dashboard/Pages/Dashboard', [
            'stats' => $stats,
            'recentRequests' => $recentRequests,
            'recentMessages' => $recentMessages,
        ]);
    }
}
