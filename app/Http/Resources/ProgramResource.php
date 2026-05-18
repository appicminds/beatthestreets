<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'long_description' => $this->long_description,
            'category' => $this->category,
            'cover_image' => $this->cover_image,
            'video_url' => $this->video_url,
            'gallery' => $this->gallery ?? [],
            'schedule' => $this->schedule,
            'location' => $this->location,
            'duration' => $this->duration,
            'age_min' => $this->age_min,
            'age_max' => $this->age_max,
            'is_active' => $this->is_active,
            'order' => $this->order,
            'created_at' => $this->created_at,
            'sections' => ProgramSectionResource::collection($this->whenLoaded('sections')),
        ];
    }
}
