<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // ─── Relationships ──────────────────────────────────────────────────────────

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'category_id');
    }

    public function activePosts(): HasMany
    {
        return $this->hasMany(Post::class, 'category_id')
            ->where('is_active', true)
            ->orderBy('order');
    }

    // ─── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
