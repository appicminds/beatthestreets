<?php

namespace App\Http\Resources;

use App\Http\Resources\AssessmentResultResource;
use App\Http\Resources\AssessmentScoreResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentAttemptResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'public_id' => $this->public_id,
            'status' => $this->status,
            'total_slides' => $this->total_slides,
            'answered_slides' => $this->answered_slides,
            'total_time_ms' => $this->total_time_ms,
            'started_at' => $this->started_at?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'deck' => new AssessmentResource($this->whenLoaded('deck')),
            'scores' => AssessmentScoreResource::collection($this->whenLoaded('scores')),
            'result' => new AssessmentResultResource($this->whenLoaded('result')),
            'career_matches' => $this->whenLoaded('careerMatches', fn() => $this->careerMatches->map(fn($m) => [
                'rank' => $m->rank,
                'match_percentage' => $m->match_percentage,
                'matching_dimensions' => $m->matching_dimensions,
                'career' => $m->career ? [
                    'id' => $m->career->id,
                    'name' => $m->career->name,
                    'slug' => $m->career->slug,
                    'description' => $m->career->description,
                    'image' => $m->career->image ? asset('storage/' . $m->career->image) : null,
                    'education_level' => $m->career->education_level,
                    'onet_code' => $m->career->onet_code,
                ] : null,
            ])),
        ];
    }
}
