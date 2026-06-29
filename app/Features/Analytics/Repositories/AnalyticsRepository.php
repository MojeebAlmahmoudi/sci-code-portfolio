<?php

namespace App\Features\Analytics\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Features\Analytics\Contracts\AnalyticsRepositoryInterface;
use App\Features\Analytics\Models\Visitor;
use Carbon\Carbon;

class AnalyticsRepository extends BaseRepository implements AnalyticsRepositoryInterface
{
    public function __construct(Visitor $model)
    {
        parent::__construct($model);
    }

    public function getRecentVisitors(int $limit = 100)
    {
        return $this->model->latest('visited_at')->limit($limit)->get();
    }

    public function getVisitorStats()
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'today' => $this->model->where('visited_at', '>=', $today)->count(),
            'week' => $this->model->where('visited_at', '>=', $thisWeek)->count(),
            'month' => $this->model->where('visited_at', '>=', $thisMonth)->count(),
            'total' => $this->model->count(),
        ];
    }
}
