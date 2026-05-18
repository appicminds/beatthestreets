<?php

namespace App\Filters;

use Illuminate\Http\Request;

class TestimonialFilter extends AbstractFilter
{
    protected array $sortable = ['author', 'rating', 'created_at'];
    protected array $searchable = ['author', 'role', 'company', 'content'];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOLEAN)),
            'featured' => fn($q, $v) => $q->where('featured', filter_var($v, FILTER_VALIDATE_BOOLEAN)),
        ];
    }
}
