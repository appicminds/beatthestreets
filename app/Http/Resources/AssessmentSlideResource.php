<?php

namespace App\Http\Resources;

use App\Http\Resources\AssessmentSlideOptionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentSlideResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'card_type' => $this->card_type,
            'prompt' => $this->prompt,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'media' => $this->media,
            'time_limit_seconds' => $this->time_limit_seconds,
            'auto_advance' => $this->auto_advance,
            'order' => $this->order,
            'options' => AssessmentSlideOptionResource::collection($this->whenLoaded('options')),
        ];
    }
}
