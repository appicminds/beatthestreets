<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\AddressHour;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $address = Address::updateOrCreate(
            ['name' => 'Main Office'],
            [
                'street' => '123 Main Street',
                'city' => 'Chicago',
                'state' => 'IL',
                'zip' => '60601',
                'country' => 'US',
                'phone' => '+1 (555) 000-0000',
                'email' => 'info@beatthestreets.org',
                'latitude' => 41.8781136,
                'longitude' => -87.6297982,
                'is_primary' => true,
                'is_active' => true,
            ]
        );

        $hours = [
            'monday' => ['open_time' => '09:00:00', 'close_time' => '17:00:00', 'is_closed' => false],
            'tuesday' => ['open_time' => '09:00:00', 'close_time' => '17:00:00', 'is_closed' => false],
            'wednesday' => ['open_time' => '09:00:00', 'close_time' => '17:00:00', 'is_closed' => false],
            'thursday' => ['open_time' => '09:00:00', 'close_time' => '17:00:00', 'is_closed' => false],
            'friday' => ['open_time' => '09:00:00', 'close_time' => '16:00:00', 'is_closed' => false],
            'saturday' => ['open_time' => null, 'close_time' => null, 'is_closed' => true],
            'sunday' => ['open_time' => null, 'close_time' => null, 'is_closed' => true],
        ];

        foreach ($hours as $day => $data) {
            AddressHour::updateOrCreate(
                ['address_id' => $address->id, 'day_of_week' => $day],
                $data
            );
        }
    }
}
