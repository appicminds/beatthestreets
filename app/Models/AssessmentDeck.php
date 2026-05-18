<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class AssessmentDeck extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    protected $table = 'assessment_decks';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'cover_image',
        'icon',
        'total_slides',
        'estimated_minutes',
        'is_quick_mode',
        'shuffle_slides',
        'show_progress_bar',
        'allow_back_navigation',
        'scoring_config',
        'ai_prompt_config',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_quick_mode' => 'boolean',
            'shuffle_slides' => 'boolean',
            'show_progress_bar' => 'boolean',
            'allow_back_navigation' => 'boolean',
            'is_active' => 'boolean',
            'scoring_config' => 'array',
            'ai_prompt_config' => 'array',
        ];
    }

    public function slides(): HasMany
    {
        return $this->hasMany(AssessmentSlide::class, 'deck_id')->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class, 'deck_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected static function booted(): void
    {
        static::creating(function (self $deck) {
            if (empty($deck->slug)) {
                $deck->slug = Str::slug($deck->name);
            }
        });
    }
}
