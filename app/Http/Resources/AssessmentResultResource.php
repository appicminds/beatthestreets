<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'archetype' => $this->archetype ? [
                'name' => $this->archetype->name,
                'slug' => $this->archetype->slug,
                'description' => $this->archetype->description,
                'traits' => $this->archetype->traits,
                'video_url' => $this->archetype->video_url,
                'cover_image' => $this->archetype->cover_image
                    ? asset('storage/' . $this->archetype->cover_image)
                    : null,
            ] : null,
            'personality_blend_title' => $this->personality_blend_title,
            'blend_description' => $this->blend_description,
            'strengths' => $this->strengths,
            'growth_areas' => $this->growth_areas,
            'tools_to_use' => $this->tools_to_use,
            'dimension_explanations' => $this->dimension_explanations,
            'career_suggestions' => $this->career_suggestions,
            'benefit_tags' => $this->benefit_tags,
            'summary' => $this->summary,
            'share_token' => $this->share_token,
            'is_generating' => is_null($this->generated_at),
            'generated_at' => $this->generated_at?->toISOString(),
            // Scores included when the attempt relationship is loaded
            'scores' => AssessmentScoreResource::collection(
                $this->whenLoaded('attempt', fn() => $this->attempt->scores ?? collect())
            ),
        ];
    }
}
