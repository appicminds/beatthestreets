<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class JobApplicationResource extends JsonResource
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
            'job' => new JobResource($this->whenLoaded('job')),
            'user' => new UserResource($this->whenLoaded('user')),
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'resume_url' => $this->resume_url ? Storage::url($this->resume_url) : null,
            'portfolio_url' => $this->portfolio_url,
            'cover_letter' => $this->cover_letter,
            'admin_notes' => $this->admin_notes,
            'status' => $this->status,
            'created_at' => $this->created_at,
        ];
    }
}

