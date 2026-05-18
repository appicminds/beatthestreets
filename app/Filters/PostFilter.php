<?php

namespace App\Filters;

use Illuminate\Http\Request;

class PostFilter extends AbstractFilter
{
    protected array $sortable = ['title', 'created_at', 'published_at', 'order'];

    protected array $searchable = ['title', 'excerpt', 'body'];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'category' => fn($q, $v) => $q->whereHas('category', fn($c) => $c->where('slug', $v)),
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOLEAN)),
            'is_featured' => fn($q, $v) => $q->where('is_featured', filter_var($v, FILTER_VALIDATE_BOOLEAN)),
        ];
    }
}
