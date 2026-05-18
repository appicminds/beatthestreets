<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected Builder $builder;

    public function __construct(protected Request $request)
    {
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->fields() as $field => $value) {
            if (method_exists($this, $field)) {
                $this->{$field}($value);
            }
        }

        return $this->builder;
    }

    protected function fields(): array
    {
        return array_filter(
            $this->request->all(),
            fn($value) => !is_null($value)
        );
    }
}
