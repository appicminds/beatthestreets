<?php

namespace App\Models;

use App\Models\Concerns\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Program extends Model
{
    use HasFactory, Filterable, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    protected $fillable = [
        'title',
        'slug',
        'description',
        'long_description',
        'category',
        'cover_image',
        'video_url',
        'gallery',
        'schedule',
        'location',
        'duration',
        'age_min',
        'age_max',
        'is_active',
        'order',
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_active' => 'boolean',
        'age_min' => 'integer',
        'age_max' => 'integer',
        'order' => 'integer',
    ];

    /** Active sections ordered by `order`. */
    public function sections(): HasMany
    {
        return $this->hasMany(ProgramSection::class)->where('is_active', true)->orderBy('order');
    }

    /** All sections (including inactive), ordered. */
    public function allSections(): HasMany
    {
        return $this->hasMany(ProgramSection::class)->orderBy('order');
    }
}
