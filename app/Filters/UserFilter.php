<?php

namespace App\Filters;

use Illuminate\Http\Request;

class UserFilter extends AbstractFilter
{
    protected array $sortable = ['name', 'email', 'created_at'];
    protected array $searchable = ['name', 'email'];

    protected array $filters = [];

    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->filters = [
            'role' => fn($q, $v) => $q->whereHas('roles', fn($q) => $q->where('name', $v)),
            'is_active' => fn($q, $v) => $q->where('is_active', filter_var($v, FILTER_VALIDATE_BOOL)),
            'verified' => fn($q, $v) => filter_var($v, FILTER_VALIDATE_BOOL) ? $q->whereNotNull('email_verified_at') : $q->whereNull('email_verified_at'),
            'signup_source' => fn($q, $v) => $q->where('signup_source', $v),
            'department' => fn($q, $v) => $q->whereHas('department', fn($q) => $q->where('name', $v)),
        ];
    }
}
