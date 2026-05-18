<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Job;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $engId = Department::where('slug', 'engineering')->value('id');
        $mktId = Department::where('slug', 'marketing')->value('id');
        $progId = Department::where('slug', 'programs')->value('id');

        $jobs = [
            // Engineering
            [
                'title' => 'Full Stack Developer',
                'slug' => 'full-stack-developer',
                'description' => 'Build and maintain web applications for the BeatStreet platform.',
                'location' => 'Lagos, Nigeria',
                'type' => 'full-time',
                'is_paid' => true,
                'is_active' => true,
                'department_id' => $engId,
            ],
            [
                'title' => 'Mobile Developer Intern',
                'slug' => 'mobile-developer-intern',
                'description' => 'Support the development of our iOS and Android applications.',
                'location' => 'Remote',
                'type' => 'internship',
                'is_paid' => false,
                'is_active' => true,
                'department_id' => $engId,
            ],
            [
                'title' => 'DevOps Engineer (Contract)',
                'slug' => 'devops-engineer-contract',
                'description' => 'Manage CI/CD pipelines, infrastructure, and deployment automation.',
                'location' => 'Lagos, Nigeria',
                'type' => 'contract',
                'is_paid' => true,
                'is_active' => true,
                'department_id' => $engId,
            ],
            // Marketing
            [
                'title' => 'Content Marketing Manager',
                'slug' => 'content-marketing-manager',
                'description' => 'Drive content strategy, social media presence, and brand voice.',
                'location' => 'Lagos, Nigeria',
                'type' => 'full-time',
                'is_paid' => true,
                'is_active' => true,
                'department_id' => $mktId,
            ],
            [
                'title' => 'Graphic Design Intern',
                'slug' => 'graphic-design-intern',
                'description' => 'Create engaging visual content for digital and print campaigns.',
                'location' => 'Remote',
                'type' => 'internship',
                'is_paid' => false,
                'is_active' => true,
                'department_id' => $mktId,
            ],
            [
                'title' => 'Community Engagement Coordinator',
                'slug' => 'community-engagement-coordinator',
                'description' => 'Build relationships with youth communities and partner organizations.',
                'location' => 'Lagos, Nigeria',
                'type' => 'part-time',
                'is_paid' => true,
                'is_active' => true,
                'department_id' => $mktId,
            ],
            // Programs
            [
                'title' => 'Program Facilitator – Music',
                'slug' => 'program-facilitator-music',
                'description' => 'Lead weekly music sessions and mentor young participants.',
                'location' => 'Lagos, Nigeria',
                'type' => 'part-time',
                'is_paid' => true,
                'is_active' => true,
                'department_id' => $progId,
            ],
            [
                'title' => 'Program Coordinator',
                'slug' => 'program-coordinator',
                'description' => 'Coordinate logistics, scheduling, and volunteer management across all programs.',
                'location' => 'Lagos, Nigeria',
                'type' => 'full-time',
                'is_paid' => true,
                'is_active' => true,
                'department_id' => $progId,
            ],
            [
                'title' => 'Youth Mentorship Lead',
                'slug' => 'youth-mentorship-lead',
                'description' => 'Design and deliver structured mentorship activities for at-risk youth.',
                'location' => 'Lagos, Nigeria',
                'type' => 'full-time',
                'is_paid' => true,
                'is_active' => false,
                'department_id' => $progId,
            ],
        ];

        foreach ($jobs as $data) {
            Job::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
