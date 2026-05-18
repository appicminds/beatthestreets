<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => (float) $this->amount,
            'frequency' => $this->frequency,
            'status' => $this->status,
            'donor_name' => $this->is_anonymous ? null : $this->donor_name,
            'is_anonymous' => $this->is_anonymous,
            'message' => $this->message,
            'donated_at' => $this->donated_at,
            'tier' => $this->whenLoaded('tier', fn() => [
                'id' => $this->tier->id,
                'label' => $this->tier->label,
                'amount' => (float) $this->tier->amount,
            ]),
            'created_at' => $this->created_at,
        ];
    }
}
