<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ResendVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:users,email',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'email' => ['description' => 'The registered email address to resend the verification code to.', 'example' => 'user@example.com'],
        ];
    }
}
