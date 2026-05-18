<?php

namespace App\Filters;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class NotificationFilter extends AbstractFilter
{
    protected array $sortable = ['created_at', 'category'];
    protected array $searchable = ['data'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'read' => fn($q, $v) => $v ? $q->whereNotNull('read_at') : $q->whereNull('read_at'),
            'category' => fn($q, $v) => $q->where('category', $v),
        ];
    }
}
