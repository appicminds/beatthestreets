<?php

namespace App\Filters;

use Illuminate\Http\Request;

class JobFilter extends AbstractFilter
{
    protected array $sortable = ['title', 'created_at', 'type'];
    protected array $searchable = ['title', 'description', 'location'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'type' => fn($q, $v) => $q->where('type', $v),
            'paid' => fn($q, $v) => $q->where('is_paid', filter_var($v, FILTER_VALIDATE_BOOL)),
            'location' => fn($q, $v) => $q->where('location', 'like', "%{$v}%"),
            'department' => fn($q, $v) => $q->where('department_id', $v),
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOL)),
        ];
    }
}
