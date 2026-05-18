<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class JobApplyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'resume' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
            'portfolio_url' => ['nullable', 'url', 'max:500'],
            'cover_letter' => ['nullable', 'string'],
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'name' => ['description' => 'Full name of the applicant.', 'example' => 'Jane Doe'],
            'email' => ['description' => 'Email address of the applicant.', 'example' => 'jane@example.com'],
            'phone' => ['description' => 'Phone number of the applicant.', 'example' => '+2348012345678'],
            'resume' => ['description' => 'Resume file (PDF, DOC, or DOCX, max 2MB).'],
            'cover_letter' => ['description' => 'Optional cover letter text.', 'example' => 'I am excited to apply...'],
        ];
    }
}
