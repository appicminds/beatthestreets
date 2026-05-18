<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentSlideOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'slide_id',
        'label',
        'text',
        'image',
        'dimension_weights',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'dimension_weights' => 'array',
        ];
    }

    public function slide(): BelongsTo
    {
        return $this->belongsTo(AssessmentSlide::class, 'slide_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(AssessmentResponse::class, 'option_id');
    }
}
