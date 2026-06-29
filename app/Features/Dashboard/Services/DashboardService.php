<?php

namespace App\Features\Dashboard\Services;

class DashboardService
{
    /**
     * Get aggregated statistics for the dashboard
     */
    public function getStats(): array
    {
        return [
            'total_users' => \App\Models\User::count(),
            // Add other stats as we build those features
        ];
    }
}
