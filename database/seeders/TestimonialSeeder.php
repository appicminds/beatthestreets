<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'author' => 'Jordan M.',
                'role' => 'Programme Graduate',
                'company' => null,
                'content' => 'Beat the Streets gave me a safe space to express myself through music. The mentors here changed my life and helped me find my voice.',
                'rating' => 5,
                'featured' => true,
                'is_active' => true,
            ],
            [
                'author' => 'Sarah T.',
                'role' => 'Parent',
                'company' => null,
                'content' => 'My son struggled with confidence before joining. After six months with Beat the Streets he is a completely different kid — happier, more focused, and passionate about music.',
                'rating' => 5,
                'featured' => true,
                'is_active' => true,
            ],
            [
                'author' => 'Marcus L.',
                'role' => 'Workshop Volunteer',
                'company' => null,
                'content' => 'I volunteer here every weekend because I believe in what they do. The energy in those sessions is electric. These young people are incredibly talented.',
                'rating' => 5,
                'featured' => false,
                'is_active' => true,
            ],
            [
                'author' => 'Aisha K.',
                'role' => 'Community Partner',
                'company' => 'Local Youth Centre',
                'content' => 'Partnering with Beat the Streets has been one of the best decisions we\'ve made. Their approach is professional, compassionate, and genuinely impactful.',
                'rating' => 5,
                'featured' => true,
                'is_active' => true,
            ],
            [
                'author' => 'Theo R.',
                'role' => 'Student',
                'company' => null,
                'content' => 'I learned beat-making, freestyling, and how to write lyrics. Most importantly I learned discipline and how to work in a team.',
                'rating' => 4,
                'featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $data) {
            Testimonial::firstOrCreate(
                ['author' => $data['author'], 'content' => $data['content']],
                $data
            );
        }
    }
}
