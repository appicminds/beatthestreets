<?php

namespace App\Filters;

use Illuminate\Http\Request;

class SlideFilter extends AbstractFilter
{
    protected array $sortable = ['order', 'card_type', 'created_at'];
    protected array $searchable = ['prompt'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'card_type' => fn($q, $v) => $q->where('card_type', $v),
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOL)),
        ];
    }
}
