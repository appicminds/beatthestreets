<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentResource extends JsonResource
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
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'description' => $this->description,
            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
            'icon' => $this->icon,
            'total_slides' => $this->total_slides,
            'estimated_minutes' => $this->estimated_minutes,
            'is_quick_mode' => $this->is_quick_mode,
            'shuffle_slides' => $this->shuffle_slides,
            'show_progress_bar' => $this->show_progress_bar,
            'allow_back_navigation' => $this->allow_back_navigation,
            'is_active' => $this->is_active,
        ];
    }
}
