<?php

namespace App\Notifications\Jobs;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobApplicationReceivedNotification extends Notification implements ShouldQueue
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
            ->subject('Application Received — ' . $this->job->title)
            ->greeting('Hi ' . $this->application->name . '!')
            ->line('We have received your application for the **' . $this->job->title . '** position.')
            ->line('Our team will review your application and get back to you shortly.')
            ->line('Application status: **' . ucfirst($this->application->status) . '**');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'jobs',
            'title' => 'Application Received',
            'body' => 'Your application for "' . $this->job->title . '" has been received.',
            'action_url' => '/my-applications/' . $this->application->id,
            'action_text' => 'View Application',
            'application_id' => $this->application->id,
            'job_id' => $this->job->id,
        ];
    }
}
