<?php

namespace App\Filters;

use Illuminate\Http\Request;

class AttemptFilter extends AbstractFilter
{
    protected array $sortable = ['created_at', 'completed_at', 'status'];
    protected array $searchable = [];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'status' => fn($q, $v) => $q->where('status', $v),
            'deck_id' => fn($q, $v) => $q->where('deck_id', $v),
            'user_id' => fn($q, $v) => $q->where('user_id', $v),
        ];
    }
}
