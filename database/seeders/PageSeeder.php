<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'page' => [
                    'title' => 'Home',
                    'slug' => 'home',
                    'type' => 'home',
                    'meta_title' => 'Beat the Streets – Inspiring Youth Through Music',
                    'meta_description' => 'Beat the Streets empowers youth through hip-hop education, performance, and community.',
                    'is_active' => true,
                ],
                'sections' => [
                    [
                        'type' => 'hero',
                        'order' => 0,
                        'content' => [
                            'headline' => 'Inspiring Youth Through Music',
                            'subheadline' => 'We empower young people through hip-hop education, performance, and community connection.',
                            'cta_text' => 'Get Involved',
                            'cta_url' => '/contact',
                        ],
                    ],
                    [
                        'type' => 'about',
                        'order' => 1,
                        'content' => [
                            'title' => 'About Beat the Streets',
                            'body' => 'Beat the Streets is a nonprofit dedicated to using the power of hip-hop culture to inspire and uplift the next generation. We run workshops, mentorship programmes, and community events that give young people a positive outlet and a pathway to success.',
                            'image_url' => '',
                        ],
                    ],
                    [
                        'type' => 'services',
                        'order' => 2,
                        'content' => [
                            'title' => 'What We Do',
                            'subtitle' => 'Explore our programmes and services designed to empower youth.',
                        ],
                    ],
                    [
                        'type' => 'testimonials',
                        'order' => 3,
                        'content' => [
                            'title' => 'What People Are Saying',
                            'subtitle' => 'Hear from the young people and communities we serve.',
                        ],
                    ],
                    [
                        'type' => 'cta',
                        'order' => 4,
                        'content' => [
                            'title' => 'Ready to Make a Difference?',
                            'body' => 'Join us as a volunteer, donor, or community partner. Every contribution helps change a young person\'s life.',
                            'button_text' => 'Get in Touch',
                            'button_url' => '/contact',
                        ],
                    ],
                ],
            ],
            [
                'page' => [
                    'title' => 'About Us',
                    'slug' => 'about',
                    'type' => 'about',
                    'meta_title' => 'About Us – Beat the Streets',
                    'meta_description' => 'Learn about our story, mission, and the team behind Beat the Streets.',
                    'is_active' => true,
                ],
                'sections' => [
                    [
                        'type' => 'hero',
                        'order' => 0,
                        'content' => [
                            'headline' => 'Our Story',
                            'subheadline' => 'Founded with a simple belief: music and creativity can transform lives.',
                            'cta_text' => '',
                            'cta_url' => '',
                        ],
                    ],
                    [
                        'type' => 'mission',
                        'order' => 1,
                        'content' => [
                            'title' => 'Our Mission',
                            'body' => 'To provide young people with the skills, confidence, and opportunities they need to thrive — using hip-hop culture as the vehicle for change.',
                            'quote' => 'Music is the shorthand of emotion.',
                        ],
                    ],
                    [
                        'type' => 'location',
                        'order' => 2,
                        'content' => [
                            'title' => 'Find Us',
                            'subtitle' => 'We operate from multiple locations across the city.',
                        ],
                    ],
                ],
            ],
            [
                'page' => [
                    'title' => 'Contact',
                    'slug' => 'contact',
                    'type' => 'contact',
                    'meta_title' => 'Contact Us – Beat the Streets',
                    'meta_description' => 'Get in touch with Beat the Streets. We\'d love to hear from you.',
                    'is_active' => true,
                ],
                'sections' => [
                    [
                        'type' => 'hero',
                        'order' => 0,
                        'content' => [
                            'headline' => 'Get in Touch',
                            'subheadline' => 'Have a question, want to volunteer, or looking to partner with us? Drop us a message.',
                            'cta_text' => '',
                            'cta_url' => '',
                        ],
                    ],
                    [
                        'type' => 'location',
                        'order' => 1,
                        'content' => [
                            'title' => 'Our Locations',
                            'subtitle' => 'Visit us at any of our community hubs.',
                        ],
                    ],
                ],
            ],
        ];

        foreach ($pages as $item) {
            $page = Page::updateOrCreate(['slug' => $item['page']['slug']], $item['page']);

            // Replace sections
            $page->allSections()->delete();
            foreach ($item['sections'] as $sec) {
                PageSection::create([
                    'page_id' => $page->id,
                    'type' => $sec['type'],
                    'content' => $sec['content'],
                    'order' => $sec['order'],
                    'is_active' => true,
                ]);
            }
        }
    }
}
