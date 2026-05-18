<?php

namespace App\Exceptions;

use RuntimeException;

class EmailNotVerifiedException extends RuntimeException
{
    public function __construct(private string $email)
    {
        parent::__construct('Please verify your email address before logging in.');
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
