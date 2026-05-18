<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Youth Music Academy',
                'slug' => 'youth-music-academy',
                'description' => 'An immersive music program for young talent aged 10–18.',
                'long_description' => 'Students explore songwriting, production, and live performance in a structured 12-week curriculum led by professional musicians.',
                'category' => 'Music',
                'schedule' => 'Saturdays 10 AM – 1 PM',
                'duration' => '12 weeks',
                'age_min' => 10,
                'age_max' => 18,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Dance & Movement Workshop',
                'slug' => 'dance-movement-workshop',
                'description' => 'Contemporary and traditional dance styles for youth aged 8–16.',
                'long_description' => 'Covering hip-hop, afrobeat, and contemporary styles, this workshop builds coordination, confidence, and creative expression.',
                'category' => 'Dance',
                'schedule' => 'Tuesdays & Thursdays 4 – 6 PM',
                'duration' => '8 weeks',
                'age_min' => 8,
                'age_max' => 16,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Digital Arts & Media',
                'slug' => 'digital-arts-media',
                'description' => 'Creative tech program covering graphic design, video, and social media storytelling.',
                'long_description' => 'Participants learn Adobe Creative Suite, video editing, and brand storytelling — building real portfolio pieces under industry mentorship.',
                'category' => 'Technology',
                'schedule' => 'Wednesdays 5 – 7 PM',
                'duration' => '10 weeks',
                'age_min' => 14,
                'age_max' => 24,
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($programs as $data) {
            Program::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
