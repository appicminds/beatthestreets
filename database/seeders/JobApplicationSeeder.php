<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Database\Seeder;

class JobApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $applicants = [
            ['name' => 'Amara Okafor', 'email' => 'amara.okafor@example.com', 'phone' => '+2348011111111'],
            ['name' => 'Chidi Nwosu', 'email' => 'chidi.nwosu@example.com', 'phone' => '+2348022222222'],
            ['name' => 'Fatima Bello', 'email' => 'fatima.bello@example.com', 'phone' => '+2348033333333'],
        ];

        $statuses = ['pending', 'reviewed', 'shortlisted'];

        $jobs = Job::where('is_active', true)->get();

        foreach ($jobs as $job) {
            foreach ($applicants as $i => $applicant) {
                JobApplication::updateOrCreate(
                    ['job_id' => $job->id, 'email' => $applicant['email']],
                    [
                        'name' => $applicant['name'],
                        'phone' => $applicant['phone'],
                        'cover_letter' => "I am very excited to apply for the {$job->title} role at BeatStreet. My background aligns well with the requirements and I am eager to contribute.",
                        'resume_url' => null,
                        'status' => $statuses[$i % count($statuses)],
                    ]
                );
            }
        }
    }
}
