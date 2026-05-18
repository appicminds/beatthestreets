<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AssessmentAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id',
        'user_id',
        'deck_id',
        'status',
        'slide_order',
        'total_slides',
        'answered_slides',
        'total_time_ms',
        'started_at',
        'completed_at',
        'device',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'slide_order' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function deck(): BelongsTo
    {
        return $this->belongsTo(AssessmentDeck::class, 'deck_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(AssessmentResponse::class, 'attempt_id');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(AssessmentScore::class, 'attempt_id');
    }

    public function result(): HasOne
    {
        return $this->hasOne(AssessmentResult::class, 'attempt_id');
    }

    public function careerMatches(): HasMany
    {
        return $this->hasMany(CareerMatch::class, 'attempt_id')->orderBy('rank');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }
}

