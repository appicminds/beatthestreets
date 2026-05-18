<?php

namespace App\Filters;

use Illuminate\Http\Request;

class ProgramFilter extends AbstractFilter
{
    protected array $sortable = ['title', 'created_at', 'order', 'category'];
    protected array $searchable = ['title', 'description', 'category'];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOL)),
            'category' => fn($q, $v) => $q->where('category', $v),
        ];
    }
}
