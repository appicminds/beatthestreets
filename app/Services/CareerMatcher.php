<?php

namespace App\Services;

use App\Models\AssessmentAttempt;
use App\Models\CareerMatch;

class CareerMatcher
{
    /**
     * Match top careers for an attempt using normalized RIASEC scores.
     * Defensive: if no careers exist (Phase 11 not run), skip silently.
     */
    public function matchAndStore(AssessmentAttempt $attempt, array $normalizedScores): void
    {
        // Career model may not exist yet (Phase 11)
        if (!class_exists(\App\Models\Career::class)) {
            return;
        }

        /** @var \App\Models\Career $careerModel */
        $careerModel = \App\Models\Career::class;

        if ($careerModel::count() === 0) {
            return;
        }

        $careers = $careerModel::whereNotNull('riasec_profile')->get();
        if ($careers->isEmpty()) {
            return;
        }

        $matches = [];
        foreach ($careers as $career) {
            $profile = $career->riasec_profile ?? [];
            $score = $this->calculateMatch($normalizedScores, $profile);

            $matchingDimensions = collect($profile)
                ->filter(fn($w) => $w > 0)
                ->keys()
                ->filter(fn($dim) => isset($normalizedScores[$dim]) && $normalizedScores[$dim] >= 34)
                ->values()
                ->toArray();

            $matches[] = [
                'career_id' => $career->id,
                'match_percentage' => round($score, 2),
                'matching_dimensions' => $matchingDimensions,
            ];
        }

        // Sort by match percentage desc, take top 10
        usort($matches, fn($a, $b) => $b['match_percentage'] <=> $a['match_percentage']);
        $top = array_slice($matches, 0, 10);

        foreach ($top as $rank => $match) {
            CareerMatch::create([
                'attempt_id' => $attempt->id,
                'career_id' => $match['career_id'],
                'match_percentage' => $match['match_percentage'],
                'matching_dimensions' => $match['matching_dimensions'],
                'rank' => $rank + 1,
            ]);
        }
    }

    private function calculateMatch(array $userScores, array $careerProfile): float
    {
        $total = 0.0;
        $weight = 0.0;

        foreach ($careerProfile as $dim => $w) {
            $w = (float) $w;
            $userScore = ($userScores[$dim] ?? 0.0) / 100.0; // normalize 0-1
            $total += $userScore * $w;
            $weight += $w;
        }

        return $weight > 0 ? ($total / $weight) * 100.0 : 0.0;
    }
}
