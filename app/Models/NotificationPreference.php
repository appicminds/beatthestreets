<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'category',
        'via_mail',
        'via_database',
        'via_broadcast',
    ];

    protected $casts = [
        'via_mail' => 'boolean',
        'via_database' => 'boolean',
        'via_broadcast' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
