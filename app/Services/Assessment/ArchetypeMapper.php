<?php

namespace App\Services\Assessment;

use App\Models\Archetype;

class ArchetypeMapper
{
    /**
     * Map normalized RIASEC scores to an Archetype.
     * Tries top-2-dimension slug ("dim1_dim2"), then single-dimension slug, then first active.
     */
    public function map(array $normalizedScores): ?Archetype
    {
        if (empty($normalizedScores)) {
            return null;
        }

        arsort($normalizedScores);
        $sorted = array_keys($normalizedScores);

        $top1 = $sorted[0] ?? null;
        $top2 = $sorted[1] ?? null;

        // Try combined slug in both orders
        if ($top1 && $top2) {
            $slug = "{$top1}_{$top2}";
            $archetype = Archetype::active()->where('slug', $slug)->first();
            if ($archetype) {
                return $archetype;
            }

            $slug = "{$top2}_{$top1}";
            $archetype = Archetype::active()->where('slug', $slug)->first();
            if ($archetype) {
                return $archetype;
            }
        }

        // Fall back to single-dimension slug
        if ($top1) {
            $archetype = Archetype::active()->where('slug', $top1)->first();
            if ($archetype) {
                return $archetype;
            }
        }

        // Ultimate fallback
        return Archetype::active()->first();
    }
}
