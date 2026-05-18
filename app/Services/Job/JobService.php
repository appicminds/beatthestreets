<?php

namespace App\Services\Job;

use App\Filters\JobApplicationFilter;
use App\Filters\JobFilter;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use App\Notifications\Jobs\ApplicationStatusUpdatedNotification;
use App\Notifications\Jobs\JobApplicationReceivedNotification;
use App\Notifications\Jobs\NewJobApplicationAdminNotification;
use App\Notifications\Jobs\NewJobPostedNotification;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class JobService
{
    public function paginate(Request $request): LengthAwarePaginator
    {
        return (new JobFilter($request))
            ->apply(Job::query()->where('is_active', true)->with('department:id,name')->withCount('applications'))
            ->paginate($request->query('per_page', 15));
    }

    public function paginateAll(Request $request): LengthAwarePaginator
    {
        return (new JobFilter($request))
            ->apply(Job::query()->with('department:id,name')->withCount('applications'))
            ->paginate($request->query('per_page', 15));
    }

    public function findBySlug(string $slug): Job
    {
        return Job::where('slug', $slug)->where('is_active', true)->with('department:id,name')->firstOrFail();
    }

    public function findById(int $id): Job
    {
        return Job::with('department:id,name')->findOrFail($id);
    }

    public function store(array $data, ?UploadedFile $image = null): Job
    {
        if ($image) {
            $data['cover_image'] = $image->store('jobs', 'public');
        }

        $job = Job::create($data);

        try {
            $admins = User::role(['super_admin', 'admin'])->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewJobPostedNotification($job));
            }
        } catch (\Throwable) {
        }

        return $job;
    }

    public function update(Job $job, array $data, ?UploadedFile $image = null, bool $removeImage = false): Job
    {
        if ($image) {
            if ($job->cover_image) {
                Storage::disk('public')->delete($job->cover_image);
            }
            $data['cover_image'] = $image->store('jobs', 'public');
        } elseif ($removeImage) {
            if ($job->cover_image) {
                Storage::disk('public')->delete($job->cover_image);
            }
            $data['cover_image'] = null;
        }

        $job->update($data);
        return $job->fresh(['department']);
    }

    public function destroy(Job $job): void
    {
        if ($job->cover_image) {
            Storage::disk('public')->delete($job->cover_image);
        }
        $job->delete();
    }

    public function apply(string $slug, array $data): JobApplication
    {
        $job = $this->findBySlug($slug);

        $resumePath = isset($data['resume']) && $data['resume'] instanceof UploadedFile
            ? $data['resume']->store('resumes', 'public')
            : null;

        $application = $job->applications()->create([
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'resume_url' => $resumePath,
            'portfolio_url' => $data['portfolio_url'] ?? null,
            'cover_letter' => $data['cover_letter'] ?? null,
            'status' => 'pending',
        ]);

        try {
            \Illuminate\Support\Facades\Notification::route('mail', $application->email)
                ->notify(new JobApplicationReceivedNotification($application, $job));
        } catch (\Throwable) {
        }

        try {
            $admins = User::role(['super_admin', 'admin'])->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewJobApplicationAdminNotification($application, $job));
            }
        } catch (\Throwable) {
        }

        return $application->load('job.department');
    }

    public function myApplications(Request $request, int $userId): LengthAwarePaginator
    {
        return (new JobApplicationFilter($request))
            ->apply(JobApplication::query()->where('user_id', $userId)->with('job.department:id,name'))
            ->paginate($request->query('per_page', 15));
    }

    public function updateApplicationStatus(JobApplication $application, string $status): JobApplication
    {
        $application->update(['status' => $status]);
        $application->load('job');

        try {
            \Illuminate\Support\Facades\Notification::route('mail', $application->email)
                ->notify(new ApplicationStatusUpdatedNotification($application, $application->job));

            if ($application->user_id) {
                $application->user?->notify(new ApplicationStatusUpdatedNotification($application, $application->job));
            }
        } catch (\Throwable) {
        }

        return $application;
    }

    public function allApplications(Request $request): LengthAwarePaginator
    {
        return (new JobApplicationFilter($request))
            ->apply(JobApplication::query()->with(['job:id,title,slug', 'user:id,name,email']))
            ->paginate($request->query('per_page', 25));
    }
}

