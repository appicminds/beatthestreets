<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentScoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'dimension' => $this->dimension,
            'raw_score' => $this->raw_score,
            'normalized_score' => $this->normalized_score,
            'level' => $this->level,
            'rank' => $this->rank,
        ];
    }
}
