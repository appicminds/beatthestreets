<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactVideo extends Model
{
    protected $fillable = [
        'title',
        'description',
        'video_url',
        'thumbnail',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('id');
    }

    /**
     * Auto-derive a YouTube thumbnail URL from the video_url if no thumbnail is set.
     */
    public function getAutoThumbnailAttribute(): ?string
    {
        if ($this->thumbnail) {
            return $this->thumbnail;
        }

        $url = $this->video_url;

        // YouTube
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return "https://img.youtube.com/vi/{$m[1]}/hqdefault.jpg";
        }

        return null;
    }
}
