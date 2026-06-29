<?php

namespace App\Core\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Sortable
{
    public function scopeOrdered(Builder $query, string $direction = 'asc'): Builder
    {
        return $query->orderBy('sort_order', $direction);
    }

    public function moveOrderUp(): void
    {
        // Implementation for moving order up
    }

    public function moveOrderDown(): void
    {
        // Implementation for moving order down
    }
}
