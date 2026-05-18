<?php

namespace Database\Seeders;

use App\Models\Archetype;
use Illuminate\Database\Seeder;

class ArchetypeSeeder extends Seeder
{
    public function run(): void
    {
        $archetypes = [
            // Single-dimension (RIASEC primary)
            ['name' => 'The Builder', 'slug' => 'realistic', 'description' => 'You are practical, hands-on, and love working with tools, machines, or physical systems. You excel in tangible, real-world problem solving.', 'traits' => ['practical', 'hands-on', 'mechanical', 'outdoorsy']],
            ['name' => 'The Analyst', 'slug' => 'investigative', 'description' => 'You are curious, methodical, and driven by understanding. You love research, data, and uncovering how things work at a deep level.', 'traits' => ['analytical', 'curious', 'logical', 'methodical']],
            ['name' => 'The Creator', 'slug' => 'artistic', 'description' => 'You are imaginative, expressive, and thrive on creativity. You see the world differently and channel that into art, design, writing or music.', 'traits' => ['creative', 'expressive', 'imaginative', 'original']],
            ['name' => 'The Helper', 'slug' => 'social', 'description' => 'You are empathetic, communicative, and find deep meaning in helping others grow, heal, and succeed.', 'traits' => ['empathetic', 'caring', 'communicative', 'supportive']],
            ['name' => 'The Leader', 'slug' => 'enterprising', 'description' => 'You are ambitious, persuasive, and energized by leading teams and pursuing goals. You think big and make things happen.', 'traits' => ['ambitious', 'persuasive', 'confident', 'strategic']],
            ['name' => 'The Organizer', 'slug' => 'conventional', 'description' => 'You are detail-oriented, structured, and excellent at maintaining systems and processes. You bring order and efficiency to any team.', 'traits' => ['organized', 'reliable', 'detail-oriented', 'systematic']],

            // Dual-dimension combinations
            ['name' => 'The Technical Expert', 'slug' => 'realistic_investigative', 'description' => 'You combine practical skills with deep investigative curiosity. Engineering, applied science, and technical research are natural fits.', 'traits' => ['technical', 'analytical', 'hands-on', 'problem-solver']],
            ['name' => 'The Innovator', 'slug' => 'investigative_artistic', 'description' => 'You blend rigorous analysis with creative thinking. You love designing novel solutions that are both clever and beautiful.', 'traits' => ['innovative', 'curious', 'creative', 'visionary']],
            ['name' => 'The Influencer', 'slug' => 'social_enterprising', 'description' => 'You combine warmth and ambition. You inspire others and lead with empathy, making you exceptional in roles that blend leadership with connection.', 'traits' => ['charismatic', 'empathetic', 'ambitious', 'motivating']],
            ['name' => 'The Craftsperson', 'slug' => 'conventional_realistic', 'description' => 'You pair precision with hands-on ability. You thrive in roles that require both physical skill and methodical attention to detail.', 'traits' => ['precise', 'skilled', 'dependable', 'thorough']],
        ];

        foreach ($archetypes as $data) {
            Archetype::updateOrCreate(['slug' => $data['slug']], array_merge($data, ['is_active' => true]));
        }

        $this->command->info('Archetypes seeded: ' . Archetype::count());
    }
}
