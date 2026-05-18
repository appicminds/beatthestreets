<?php

namespace App\Filters;

use Illuminate\Http\Request;

class DonationFilter extends AbstractFilter
{
    protected array $sortable = ['amount', 'created_at'];
    protected array $searchable = [];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'frequency' => fn($q, $v) => $q->where('frequency', $v),
            'status' => fn($q, $v) => $q->where('status', $v),
            'amount_min' => fn($q, $v) => $q->where('amount', '>=', $v),
            'amount_max' => fn($q, $v) => $q->where('amount', '<=', $v),
            'donor_id' => fn($q, $v) => $q->where('user_id', $v),
        ];
    }
}
