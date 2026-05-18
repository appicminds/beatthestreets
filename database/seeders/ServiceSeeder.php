<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Music Workshops',
                'slug' => 'music-workshops',
                'description' => 'Weekly hands-on workshops covering beat production, songwriting, and vocal techniques for young people aged 12–25.',
                'icon' => '🎵',
                'image' => null,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Mentorship Programme',
                'slug' => 'mentorship',
                'description' => 'One-on-one and group mentoring from industry professionals and community leaders committed to youth development.',
                'icon' => '🌟',
                'image' => null,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Community Events',
                'slug' => 'community-events',
                'description' => 'Live showcases, open-mic nights, and community festivals celebrating local talent and bringing people together.',
                'icon' => '🎤',
                'image' => null,
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $data) {
            Service::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
