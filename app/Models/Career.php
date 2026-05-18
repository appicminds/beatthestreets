<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Career extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'onet_code',
        'education_level',
        'location',
        'salary_range',
        'skills',
        'tasks',
        'riasec_profile',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'salary_range' => 'array',
            'skills' => 'array',
            'tasks' => 'array',
            'riasec_profile' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function archetypes(): BelongsToMany
    {
        return $this->belongsToMany(Archetype::class, 'archetype_career');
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
