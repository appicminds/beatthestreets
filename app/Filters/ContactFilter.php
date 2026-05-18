<?php

namespace App\Filters;

use Illuminate\Http\Request;

class ContactFilter extends AbstractFilter
{
    protected array $sortable = ['name', 'email', 'status', 'submitted_at', 'created_at'];
    protected array $searchable = ['name', 'email', 'subject', 'message'];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'status' => fn($q, $v) => $q->where('status', $v),
        ];
    }
}
