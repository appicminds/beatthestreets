<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'education_level' => $this->education_level,
            'onet_code' => $this->onet_code ?? null,
            // Pivot data — present when loaded via careerMatches relationship
            'match_percentage' => $this->whenPivotLoaded('career_matches', fn() => $this->pivot->match_percentage ?? null),
            'matching_dimensions' => $this->whenPivotLoaded('career_matches', fn() => $this->pivot->matching_dimensions ?? null),
            'rank' => $this->whenPivotLoaded('career_matches', fn() => $this->pivot->rank ?? null),
        ];
    }
}
