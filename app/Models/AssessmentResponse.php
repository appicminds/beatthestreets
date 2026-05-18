<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'slide_id',
        'option_id',
        'answer_value',
        'reaction_time_ms',
        'slide_order_position',
        'answered_at',
    ];

    protected function casts(): array
    {
        return [
            'answered_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(AssessmentAttempt::class, 'attempt_id');
    }

    public function slide(): BelongsTo
    {
        return $this->belongsTo(AssessmentSlide::class, 'slide_id');
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(AssessmentSlideOption::class, 'option_id');
    }
}

