<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class DashboardFilter extends QueryFilter
{
    public function period(string $period = 'today'): Builder
    {
        return match ($period) {
            'today' => $this->builder->whereDate('created_at', today()),
            'yesterday' => $this->builder->whereDate('created_at', today()->subDay()),
            'week' => $this->builder->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $this->builder->whereMonth('created_at', now()->month),
            'year' => $this->builder->whereYear('created_at', now()->year),
            default => $this->builder,
        };
    }
}
