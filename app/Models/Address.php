<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Address extends Model
{
    protected $fillable = [
        'name',
        'street',
        'city',
        'state',
        'zip',
        'country',
        'phone',
        'email',
        'latitude',
        'longitude',
        'is_primary',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function hours(): HasMany
    {
        return $this->hasMany(AddressHour::class)->orderByRaw(
            "FIELD(day_of_week, 'monday','tuesday','wednesday','thursday','friday','saturday','sunday')"
        );
    }

    public function hoursGrouped(): array
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $keyed = $this->hours->keyBy('day_of_week');

        return collect($days)->mapWithKeys(function (string $day) use ($keyed) {
            $hour = $keyed->get($day);
            return [
                $day => [
                    'is_closed' => $hour ? (bool) $hour->is_closed : true,
                    'open_time' => $hour?->open_time,
                    'close_time' => $hour?->close_time,
                ]
            ];
        })->all();
    }
}
