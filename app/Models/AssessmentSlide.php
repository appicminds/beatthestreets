<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'deck_id',
        'card_type',
        'prompt',
        'image',
        'media',
        'dimension_mapping',
        'time_limit_seconds',
        'auto_advance',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'media' => 'array',
            'dimension_mapping' => 'array',
            'auto_advance' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public static function binaryTypes(): array
    {
        return ['me_not_me', 'like_dislike', 'yes_no', 'swipe'];
    }

    public static function optionWeightedTypes(): array
    {
        return ['multiple_choice', 'image_pick'];
    }

    public static function scaleTypes(): array
    {
        return ['likert_5', 'frequency'];
    }

    public function deck(): BelongsTo
    {
        return $this->belongsTo(AssessmentDeck::class, 'deck_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(AssessmentSlideOption::class, 'slide_id')->orderBy('order');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(AssessmentResponse::class, 'slide_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

