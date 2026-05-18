<?php

namespace App\Filters;

use Illuminate\Http\Request;

class PageFilter extends AbstractFilter
{
    protected array $sortable = ['title', 'slug', 'type', 'created_at'];
    protected array $searchable = ['title', 'slug', 'meta_title'];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOLEAN)),
            'type' => fn($q, $v) => $q->where('type', $v),
            'slug' => fn($q, $v) => $q->where('slug', $v),
        ];
    }
}
