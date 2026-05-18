<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ApiKey extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }
    protected $fillable = [
        'service',
        'label',
        'key',
        'environment',
        'is_active',
        'last_tested_at',
        'last_test_passed',
    ];

    protected $casts = [
        'key' => 'encrypted',
        'is_active' => 'boolean',
        'last_test_passed' => 'boolean',
        'last_tested_at' => 'datetime',
    ];

    protected $hidden = ['key'];
}
