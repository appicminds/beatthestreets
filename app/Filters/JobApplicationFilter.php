<?php

namespace App\Filters;

use Illuminate\Http\Request;

class JobApplicationFilter extends AbstractFilter
{
    protected array $sortable = ['created_at', 'status', 'name'];
    protected array $searchable = ['name', 'email'];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'job_id' => fn($q, $v) => $q->where('job_id', $v),
            'status' => fn($q, $v) => $q->where('status', $v),
            'user_id' => fn($q, $v) => $q->where('user_id', $v),
        ];
    }
}
