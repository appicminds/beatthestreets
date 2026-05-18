<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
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
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'cover_image' => $this->cover_image ? asset('storage/' . $this->cover_image) : null,
            'location' => $this->location,
            'type' => $this->type,
            'is_paid' => $this->is_paid,
            'is_active' => $this->is_active,
            'google_form_url' => $this->google_form_url,
            'is_applied' => $this->resource->getAttribute('is_applied'),
            'department' => $this->whenLoaded('department', fn() => $this->department->name),
            'applications_count' => $this->whenCounted('applications'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
