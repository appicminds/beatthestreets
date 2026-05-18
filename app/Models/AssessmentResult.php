<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'archetype_id',
        'personality_blend_title',
        'blend_description',
        'strengths',
        'growth_areas',
        'tools_to_use',
        'dimension_explanations',
        'career_suggestions',
        'benefit_tags',
        'summary',
        'share_token',
        'ai_metadata',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'strengths' => 'array',
            'growth_areas' => 'array',
            'tools_to_use' => 'array',
            'dimension_explanations' => 'array',
            'career_suggestions' => 'array',
            'benefit_tags' => 'array',
            'ai_metadata' => 'array',
            'generated_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(AssessmentAttempt::class, 'attempt_id');
    }

    public function archetype(): BelongsTo
    {
        return $this->belongsTo(Archetype::class);
    }
}
