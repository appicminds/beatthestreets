<?php

namespace App\Notifications\Jobs;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewJobApplicationAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly JobApplication $application,
        public readonly Job $job,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Application: ' . $this->job->title)
            ->greeting('Hello Admin,')
            ->line('A new application has been submitted for **' . $this->job->title . '**.')
            ->line('**Applicant:** ' . $this->application->name . ' (' . $this->application->email . ')')
            ->action('Review Application', route('cms.jobs.applications'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'jobs',
            'title' => 'New Job Application',
            'body' => $this->application->name . ' applied for "' . $this->job->title . '".',
            'action_url' => '/cms/jobs/applications',
            'action_text' => 'Review Application',
            'application_id' => $this->application->id,
            'job_id' => $this->job->id,
        ];
    }
}
