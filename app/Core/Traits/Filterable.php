<?php

namespace App\Core\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Filterable
{
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $filter => $value) {
            if (method_exists($this, 'scope' . ucfirst($filter))) {
                $query->$filter($value);
            }
        }
        
        return $query;
    }
}
