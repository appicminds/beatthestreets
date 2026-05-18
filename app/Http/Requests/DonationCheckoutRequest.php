<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DonationCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tier_id' => 'nullable|exists:donation_tiers,id',
            'amount' => 'nullable|numeric|min:1|max:100000',
            'frequency' => 'required|in:one_time,monthly,quarterly,annually',
            'donor_name' => 'nullable|string|max:255',
            'donor_email' => 'required|email|max:255',
            'message' => 'nullable|string|max:1000',
            'is_anonymous' => 'boolean',
            'success_url' => 'required|url',
            'cancel_url' => 'required|url',
        ];
    }
}
