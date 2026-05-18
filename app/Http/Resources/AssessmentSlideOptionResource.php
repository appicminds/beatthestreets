<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentSlideOptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'text' => $this->text,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'dimension_weights' => $this->dimension_weights,
            'order' => $this->order,
        ];
    }
}
