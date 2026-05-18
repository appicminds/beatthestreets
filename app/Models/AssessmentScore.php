<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'dimension',
        'raw_score',
        'normalized_score',
        'level',
        'rank',
    ];

    protected function casts(): array
    {
        return [
            'raw_score' => 'decimal:2',
            'normalized_score' => 'decimal:2',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(AssessmentAttempt::class, 'attempt_id');
    }
}
