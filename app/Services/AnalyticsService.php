<?php

namespace App\Services;

use App\Http\Filters\DashboardFilter;
use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;

class AnalyticsService
{
    public function getDashboardStats(DashboardFilter $filters): array
    {
        $users = User::query()->filter($filters)->count();
        $jobs = Job::query()->filter($filters)->count();
        $applications = JobApplication::query()->filter($filters)->count();
        $assessments = Assessment::query()->filter($filters)->count();
        $assessmentAttempts = AssessmentAttempt::query()->filter($filters)->count();

        return [
            'users' => $users,
            'jobs' => $jobs,
            'applications' => $applications,
            'assessments' => $assessments,
            'assessment_attempts' => $assessmentAttempts,
        ];
    }
}
