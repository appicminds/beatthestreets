<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationTierResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => (float) $this->amount,
            'label' => $this->label,
            'description' => $this->description,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'frequency_supported' => $this->frequency_supported ?? [],
        ];
    }
}
