<?php

namespace App\Filters;

use Illuminate\Http\Request;

class CareerFilter extends AbstractFilter
{
    protected array $sortable = ['name', 'education_level', 'created_at'];
    protected array $searchable = ['name', 'description', 'location'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'location' => fn($q, $v) => $q->where('location', 'like', "%{$v}%"),
            'education_level' => fn($q, $v) => $q->where('education_level', $v),
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOL)),
        ];
    }
}
