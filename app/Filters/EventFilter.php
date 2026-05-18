<?php

namespace App\Filters;

use Illuminate\Http\Request;

class EventFilter extends AbstractFilter
{
    protected array $sortable = ['name', 'start_date', 'created_at'];
    protected array $searchable = ['name', 'description', 'location'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'category' => fn($q, $v) => $q->whereHas('category', fn($q) => $q->where('slug', $v)),
            'status' => fn($q, $v) => $q->where('status', $v),
            'is_paid' => fn($q, $v) => $q->where('is_paid', filter_var($v, FILTER_VALIDATE_BOOL)),
            'location' => fn($q, $v) => $q->where('location', 'like', "%{$v}%"),
        ];
    }
}
