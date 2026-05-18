<?php

namespace Database\Seeders;

use App\Models\AssessmentDeck;
use App\Models\AssessmentSlide;
use Illuminate\Database\Seeder;

class AssessmentDeckSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedLearningStyle();
        $this->seedCareerPersonality();
        $this->seedBigFive();
        $this->seedHealthWellness();

        $this->command->info('Assessment decks seeded: ' . AssessmentDeck::count());
        $this->command->info('Slides seeded: ' . AssessmentSlide::count());
    }

    // ------------------------------------------------------------------ Learning Style

    private function seedLearningStyle(): void
    {
        $deck = AssessmentDeck::updateOrCreate(['slug' => 'learning-style'], [
            'name' => 'Learning Style Assessment',
            'type' => 'learning_style',
            'description' => 'Discover whether you learn best through visual, auditory, reading/writing, or hands-on methods.',
            'estimated_minutes' => 5,
            'order' => 1,
            'is_active' => true,
            'show_progress_bar' => true,
            'shuffle_slides' => false,
        ]);

        $slides = [
            // Visual (5)
            ['prompt' => 'I prefer learning from diagrams, charts, and illustrations over written text.', 'dim' => ['visual' => 1.0]],
            ['prompt' => 'I use color-coding and highlighting to organize my notes and ideas.', 'dim' => ['visual' => 1.0]],
            ['prompt' => 'When navigating somewhere new, I would rather follow a map than written directions.', 'dim' => ['visual' => 1.0]],
            ['prompt' => 'I find it easier to understand data presented as a chart or graph rather than a table of numbers.', 'dim' => ['visual' => 1.0]],
            ['prompt' => 'I often visualize things in my mind to help me remember them better.', 'dim' => ['visual' => 1.0]],
            // Auditory (5)
            ['prompt' => 'I enjoy listening to podcasts or audiobooks over reading articles or books.', 'dim' => ['auditory' => 1.0]],
            ['prompt' => 'I prefer group discussions and talking through problems rather than writing them down.', 'dim' => ['auditory' => 1.0]],
            ['prompt' => 'I follow verbal instructions better than written step-by-step guides.', 'dim' => ['auditory' => 1.0]],
            ['prompt' => 'I benefit a lot from hearing a teacher or trainer explain things out loud.', 'dim' => ['auditory' => 1.0]],
            ['prompt' => 'I remember things more easily when I have heard them said rather than read them.', 'dim' => ['auditory' => 1.0]],
            // Reading/Writing (5)
            ['prompt' => 'I take detailed written notes and review them repeatedly to retain information.', 'dim' => ['reading_writing' => 1.0]],
            ['prompt' => 'Writing summaries or rewriting notes in my own words helps me understand topics better.', 'dim' => ['reading_writing' => 1.0]],
            ['prompt' => 'I prefer reading a textbook or article over watching an explanatory video.', 'dim' => ['reading_writing' => 1.0]],
            ['prompt' => 'I prefer receiving written feedback on my work rather than verbal comments.', 'dim' => ['reading_writing' => 1.0]],
            ['prompt' => 'When researching a topic, I naturally gravitate towards reading articles and books.', 'dim' => ['reading_writing' => 1.0]],
            // Kinesthetic (5)
            ['prompt' => 'I learn best through hands-on experiments and doing things rather than watching or listening.', 'dim' => ['kinesthetic' => 1.0]],
            ['prompt' => 'I like to build models or prototypes to understand how something works.', 'dim' => ['kinesthetic' => 1.0]],
            ['prompt' => 'I use physical gestures and movement to help me think or explain ideas.', 'dim' => ['kinesthetic' => 1.0]],
            ['prompt' => 'Role-playing exercises and real-world simulations help me grasp concepts quickly.', 'dim' => ['kinesthetic' => 1.0]],
            ['prompt' => 'The best way for me to learn a new skill is to immediately start practicing it in a real situation.', 'dim' => ['kinesthetic' => 1.0]],
        ];

        $this->createSlides($deck, $slides, 'like_dislike');
    }

    // ------------------------------------------------------------------ Career Personality (RIASEC)

    private function seedCareerPersonality(): void
    {
        $deck = AssessmentDeck::updateOrCreate(['slug' => 'career-personality'], [
            'name' => 'Career Personality Assessment',
            'type' => 'career_personality',
            'description' => 'Discover your Holland RIASEC career personality type and unlock matching career paths.',
            'estimated_minutes' => 6,
            'order' => 2,
            'is_active' => true,
            'show_progress_bar' => true,
            'shuffle_slides' => false,
        ]);

        $slides = [
            // Realistic (5)
            ['prompt' => 'I enjoy working with tools, machines, or equipment.', 'dim' => ['realistic' => 1.0]],
            ['prompt' => 'I like repairing or building physical structures and objects.', 'dim' => ['realistic' => 1.0]],
            ['prompt' => 'Operating heavy machinery or vehicles appeals to me.', 'dim' => ['realistic' => 1.0]],
            ['prompt' => 'I enjoy working with animals or being outdoors in nature.', 'dim' => ['realistic' => 1.0]],
            ['prompt' => 'I prefer practical, tangible work over abstract or theoretical tasks.', 'dim' => ['realistic' => 1.0]],
            // Investigative (4)
            ['prompt' => 'I love conducting research and analyzing data to find patterns.', 'dim' => ['investigative' => 1.0]],
            ['prompt' => 'Running experiments and testing hypotheses excites me.', 'dim' => ['investigative' => 1.0]],
            ['prompt' => 'I enjoy reading scientific literature and keeping up with discoveries.', 'dim' => ['investigative' => 1.0]],
            ['prompt' => 'Developing new theories or frameworks to explain phenomena is fascinating to me.', 'dim' => ['investigative' => 1.0]],
            // Artistic (3)
            ['prompt' => 'Creating artwork, music, writing, or other creative works energizes me.', 'dim' => ['artistic' => 1.0]],
            ['prompt' => 'I enjoy designing visual layouts, user interfaces, or creative presentations.', 'dim' => ['artistic' => 1.0]],
            ['prompt' => 'Writing poetry, stories, or other imaginative content comes naturally to me.', 'dim' => ['artistic' => 1.0]],
            // Social (3)
            ['prompt' => 'I find deep fulfillment in teaching, mentoring, or counseling others.', 'dim' => ['social' => 1.0]],
            ['prompt' => 'Volunteering and serving the community brings me genuine joy.', 'dim' => ['social' => 1.0]],
            ['prompt' => 'Providing emotional support to friends, family, or colleagues comes naturally to me.', 'dim' => ['social' => 1.0]],
            // Enterprising (3)
            ['prompt' => 'I thrive when managing or leading a team toward a common goal.', 'dim' => ['enterprising' => 1.0]],
            ['prompt' => 'Starting or running my own business is something I actively think about.', 'dim' => ['enterprising' => 1.0]],
            ['prompt' => 'I enjoy convincing or persuading others to adopt an idea or take action.', 'dim' => ['enterprising' => 1.0]],
            // Conventional (2)
            ['prompt' => 'Organizing files, data, or records into clear systems satisfies me.', 'dim' => ['conventional' => 1.0]],
            ['prompt' => 'Following detailed procedures and workflows helps me feel productive and in control.', 'dim' => ['conventional' => 1.0]],
        ];

        $this->createSlides($deck, $slides, 'like_dislike');
    }

    // ------------------------------------------------------------------ Big Five (OCEAN)

    private function seedBigFive(): void
    {
        $deck = AssessmentDeck::updateOrCreate(['slug' => 'big-five'], [
            'name' => 'Big Five Personality Assessment',
            'type' => 'big_five',
            'description' => 'Measure your personality across the five core dimensions: Openness, Conscientiousness, Extraversion, Agreeableness, and Neuroticism.',
            'estimated_minutes' => 7,
            'order' => 3,
            'is_active' => true,
            'show_progress_bar' => true,
            'shuffle_slides' => false,
        ]);

        $slides = [
            // Openness (4)
            ['prompt' => 'I actively seek out new experiences and adventures.', 'dim' => ['openness' => 1.0]],
            ['prompt' => 'I find abstract concepts and philosophical ideas fascinating.', 'dim' => ['openness' => 1.0]],
            ['prompt' => 'I enjoy appreciating or creating art, music, or other creative expressions.', 'dim' => ['openness' => 1.0]],
            ['prompt' => 'I am deeply curious about how the natural world and the universe work.', 'dim' => ['openness' => 1.0]],
            // Conscientiousness (4)
            ['prompt' => 'I consistently complete tasks thoroughly and on time.', 'dim' => ['conscientiousness' => 1.0]],
            ['prompt' => 'I maintain a well-organized schedule and daily routine.', 'dim' => ['conscientiousness' => 1.0]],
            ['prompt' => 'I pay close attention to details and rarely make careless mistakes.', 'dim' => ['conscientiousness' => 1.0]],
            ['prompt' => 'I set clear personal and professional goals and work steadily toward them.', 'dim' => ['conscientiousness' => 1.0]],
            // Extraversion (4)
            ['prompt' => 'I feel energized and recharged after spending time in social situations.', 'dim' => ['extraversion' => 1.0]],
            ['prompt' => 'I am comfortable being the center of attention in a group.', 'dim' => ['extraversion' => 1.0]],
            ['prompt' => 'I genuinely enjoy meeting new people and getting to know them.', 'dim' => ['extraversion' => 1.0]],
            ['prompt' => 'I am naturally talkative and expressive in social settings.', 'dim' => ['extraversion' => 1.0]],
            // Agreeableness (4)
            ['prompt' => 'I care deeply about the feelings and wellbeing of others.', 'dim' => ['agreeableness' => 1.0]],
            ['prompt' => 'I tend to avoid conflict and work hard to maintain harmony in relationships.', 'dim' => ['agreeableness' => 1.0]],
            ['prompt' => 'I generally trust people and believe in the good in others.', 'dim' => ['agreeableness' => 1.0]],
            ['prompt' => 'I am willing to put aside my own needs to help others when they ask.', 'dim' => ['agreeableness' => 1.0]],
            // Neuroticism (4)
            ['prompt' => 'I often feel anxious, stressed, or tense about everyday situations.', 'dim' => ['neuroticism' => 1.0]],
            ['prompt' => 'I get upset easily when things don\'t go according to plan.', 'dim' => ['neuroticism' => 1.0]],
            ['prompt' => 'I frequently experience mood swings throughout the day.', 'dim' => ['neuroticism' => 1.0]],
            ['prompt' => 'I worry a lot about the future and about things that might go wrong.', 'dim' => ['neuroticism' => 1.0]],
        ];

        $this->createSlides($deck, $slides, 'likert_5');
    }

    // ------------------------------------------------------------------ Health & Wellness

    private function seedHealthWellness(): void
    {
        $deck = AssessmentDeck::updateOrCreate(['slug' => 'health-wellness'], [
            'name' => 'Health & Wellness Assessment',
            'type' => 'custom',
            'description' => 'Evaluate your overall wellbeing across physical activity, nutrition, mental health, sleep, and social wellness.',
            'estimated_minutes' => 6,
            'order' => 4,
            'is_active' => true,
            'show_progress_bar' => true,
            'shuffle_slides' => false,
        ]);

        // Mix of frequency (1-5: Never/Rarely/Sometimes/Often/Always) and likert_5
        $slides = [
            // Physical Activity (4, frequency)
            ['prompt' => 'I exercise for at least 30 minutes a day.', 'dim' => ['physical_activity' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I include strength or resistance training in my weekly routine.', 'dim' => ['physical_activity' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I take breaks during long periods of sitting to stretch or walk.', 'dim' => ['physical_activity' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I participate in recreational sports or active hobbies.', 'dim' => ['physical_activity' => 1.0], 'type' => 'frequency'],
            // Nutrition (4, frequency)
            ['prompt' => 'I eat at least 5 servings of fruits and vegetables per day.', 'dim' => ['nutrition' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I drink at least 8 glasses of water throughout the day.', 'dim' => ['nutrition' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I avoid processed or junk food in my daily diet.', 'dim' => ['nutrition' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I eat balanced meals that include proteins, healthy fats, and complex carbohydrates.', 'dim' => ['nutrition' => 1.0], 'type' => 'frequency'],
            // Mental Health (4, mixed)
            ['prompt' => 'I practice mindfulness, meditation, or breathing exercises to manage stress.', 'dim' => ['mental_health' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I find healthy ways to relax and decompress from daily stress.', 'dim' => ['mental_health' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I feel emotionally balanced and resilient most of the time.', 'dim' => ['mental_health' => 1.0], 'type' => 'likert_5'],
            ['prompt' => 'When I need mental health support, I actively seek professional help or guidance.', 'dim' => ['mental_health' => 1.0], 'type' => 'frequency'],
            // Sleep (4, mixed)
            ['prompt' => 'I consistently sleep between 7 and 9 hours per night.', 'dim' => ['sleep' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I maintain a consistent sleep schedule, going to bed at the same time each night.', 'dim' => ['sleep' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I wake up feeling refreshed and ready to start the day.', 'dim' => ['sleep' => 1.0], 'type' => 'likert_5'],
            ['prompt' => 'I avoid screens (phone, TV, laptop) at least 30 minutes before bedtime.', 'dim' => ['sleep' => 1.0], 'type' => 'frequency'],
            // Social Wellness (4, mixed)
            ['prompt' => 'I invest time in building and maintaining meaningful personal connections.', 'dim' => ['social_wellness' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I participate in community, group, or team activities.', 'dim' => ['social_wellness' => 1.0], 'type' => 'frequency'],
            ['prompt' => 'I feel genuinely supported by the people around me.', 'dim' => ['social_wellness' => 1.0], 'type' => 'likert_5'],
            ['prompt' => 'I actively reach out to friends or family when I feel lonely or disconnected.', 'dim' => ['social_wellness' => 1.0], 'type' => 'frequency'],
        ];

        // Sliding per-card types
        foreach ($slides as $i => $slide) {
            $cardType = $slide['type'] ?? 'frequency';
            AssessmentSlide::updateOrCreate(
                ['deck_id' => $deck->id, 'order' => $i + 1],
                [
                    'card_type' => $cardType,
                    'prompt' => $slide['prompt'],
                    'dimension_mapping' => $slide['dim'],
                    'is_active' => true,
                ]
            );
        }

        $deck->update(['total_slides' => count($slides)]);
    }

    // ------------------------------------------------------------------ Helper

    private function createSlides(AssessmentDeck $deck, array $slides, string $defaultCardType): void
    {
        foreach ($slides as $i => $slide) {
            AssessmentSlide::updateOrCreate(
                ['deck_id' => $deck->id, 'order' => $i + 1],
                [
                    'card_type' => $slide['type'] ?? $defaultCardType,
                    'prompt' => $slide['prompt'],
                    'dimension_mapping' => $slide['dim'],
                    'is_active' => true,
                ]
            );
        }

        $deck->update(['total_slides' => count($slides)]);
    }
}
