<?php

namespace App\Services\Scoring;

use App\Models\AssessmentAttempt;
use App\Models\AssessmentSlide;

abstract class BaseScorer implements ScoringContract
{
    /**
     * Calculate raw scores per dimension by iterating responses.
     * Returns ['dimension' => ['sum' => float, 'count' => int]]
     * then converts to averages.
     */
    public function calculateRawScores(AssessmentAttempt $attempt): array
    {
        $responses = $attempt->responses()->with(['slide.options'])->get();

        $buckets = []; // ['dimension' => ['sum' => 0.0, 'count' => 0]]

        foreach ($responses as $response) {
            $slide = $response->slide;
            if (!$slide) {
                continue;
            }

            $cardType = $slide->card_type;
            $dimMap = $slide->dimension_mapping ?? [];

            if (in_array($cardType, AssessmentSlide::binaryTypes())) {
                // Positive answers: 1.0; negative: 0.0
                $score = $this->binaryScore($response->answer_value);
                foreach ($dimMap as $dimension => $weight) {
                    $buckets[$dimension]['sum'] = ($buckets[$dimension]['sum'] ?? 0.0) + ($score * (float) $weight);
                    $buckets[$dimension]['count'] = ($buckets[$dimension]['count'] ?? 0) + 1;
                }
            } elseif (in_array($cardType, AssessmentSlide::scaleTypes())) {
                // Likert 1-5 → 0.0-1.0
                $score = ((float) $response->answer_value) / 5.0;
                foreach ($dimMap as $dimension => $weight) {
                    $buckets[$dimension]['sum'] = ($buckets[$dimension]['sum'] ?? 0.0) + ($score * (float) $weight);
                    $buckets[$dimension]['count'] = ($buckets[$dimension]['count'] ?? 0) + 1;
                }
            } elseif (in_array($cardType, AssessmentSlide::optionWeightedTypes())) {
                // Use the option's own dimension_weights
                $option = $response->option;
                if ($option) {
                    foreach (($option->dimension_weights ?? []) as $dimension => $weight) {
                        $buckets[$dimension]['sum'] = ($buckets[$dimension]['sum'] ?? 0.0) + (float) $weight;
                        $buckets[$dimension]['count'] = ($buckets[$dimension]['count'] ?? 0) + 1;
                    }
                }
            }
        }

        // Convert to average raw scores
        $raw = [];
        foreach ($buckets as $dimension => $data) {
            $raw[$dimension] = $data['count'] > 0
                ? round($data['sum'] / $data['count'], 4)
                : 0.0;
        }

        return $raw;
    }

    /**
     * Max-normalize: divide each score by the maximum, then multiply by 100.
     * If all scores are 0 return 0 for each.
     */
    public function normalize(array $rawScores): array
    {
        if (empty($rawScores)) {
            return [];
        }

        $max = max($rawScores);

        if ($max == 0) {
            return array_map(fn() => 0.0, $rawScores);
        }

        return array_map(fn($v) => round(($v / $max) * 100, 2), $rawScores);
    }

    /**
     * Classify each dimension into low/medium/high.
     * high >= 67, medium >= 34, low < 34
     */
    public function classifyLevels(array $normalizedScores): array
    {
        $levels = [];
        foreach ($normalizedScores as $dimension => $score) {
            if ($score >= 67) {
                $levels[$dimension] = 'high';
            } elseif ($score >= 34) {
                $levels[$dimension] = 'medium';
            } else {
                $levels[$dimension] = 'low';
            }
        }
        return $levels;
    }

    /**
     * Rank dimensions by score descending (1 = highest).
     */
    public function rank(array $normalizedScores): array
    {
        arsort($normalizedScores);
        $ranks = [];
        $r = 1;
        foreach ($normalizedScores as $dimension => $_) {
            $ranks[$dimension] = $r++;
        }
        return $ranks;
    }

    // -----------------------------------------------------------------

    protected function binaryScore(mixed $answerValue): float
    {
        $positive = ['me', 'like', 'yes', 'right', '1', 1, true, 'true'];
        return in_array($answerValue, $positive, strict: false) ? 1.0 : 0.0;
    }
}
