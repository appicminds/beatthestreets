<?php

namespace App\Services\Scoring;

use App\Models\AssessmentAttempt;

interface ScoringContract
{
    public function calculateRawScores(AssessmentAttempt $attempt): array;
    public function normalize(array $rawScores): array;
    public function classifyLevels(array $normalizedScores): array;
    public function rank(array $normalizedScores): array;
}
