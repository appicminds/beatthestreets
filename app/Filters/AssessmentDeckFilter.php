<?php

namespace App\Filters;

use Illuminate\Http\Request;

class AssessmentDeckFilter extends AbstractFilter
{
    protected array $sortable = ['name', 'type', 'order', 'created_at'];
    protected array $searchable = ['name', 'description'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'type' => fn($q, $v) => $q->where('type', $v),
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOL)),
        ];
    }
}
