<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'career_id',
        'match_percentage',
        'education_level',
        'matching_dimensions',
        'rank',
    ];

    protected function casts(): array
    {
        return [
            'match_percentage' => 'decimal:2',
            'matching_dimensions' => 'array',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(AssessmentAttempt::class, 'attempt_id');
    }

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }
}
