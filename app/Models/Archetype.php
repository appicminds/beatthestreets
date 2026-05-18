<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Archetype extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'traits',
        'video_url',
        'cover_image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'traits' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function results()
    {
        return $this->hasMany(AssessmentResult::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
