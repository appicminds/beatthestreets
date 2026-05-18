<?php

namespace App\Filters;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

abstract class AbstractFilter
{
    protected array $filters = [];
    protected array $sortable = [];
    protected array $searchable = [];

    public function __construct(protected Request $request)
    {
    }

    public function apply(Builder $builder): Builder
    {
        // Search
        if ($search = $this->request->query('search')) {
            $builder->where(function ($q) use ($search) {
                foreach ($this->searchable as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        // Date range
        if ($from = $this->request->query('from'))
            $builder->where('created_at', '>=', $from);
        if ($to = $this->request->query('to'))
            $builder->where('created_at', '<=', $to);

        // Custom filters
        foreach ($this->filters as $key => $callback) {
            if ($value = $this->request->query($key)) {
                $callback($builder, $value);
            }
        }

        // Sort
        $sort = $this->request->query('sort', 'created_at');
        $order = $this->request->query('order', 'desc');
        if (in_array($sort, $this->sortable, true)) {
            $builder->orderBy($sort, $order);
        }

        return $builder;
    }
}
