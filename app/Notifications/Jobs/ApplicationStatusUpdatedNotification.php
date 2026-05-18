<?php

namespace App\Notifications\Jobs;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdatedNotification extends Notification implements ShouldQueue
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
        $statusLabels = [
            'pending' => 'Pending Review',
            'reviewed' => 'Under Review',
            'shortlisted' => 'Shortlisted',
            'interviewed' => 'Interview Scheduled',
            'accepted' => 'Accepted',
            'rejected' => 'Not Selected',
        ];

        $label = $statusLabels[$this->application->status] ?? ucfirst($this->application->status);

        return (new MailMessage)
            ->subject('Application Update — ' . $this->job->title)
            ->greeting('Hi ' . $this->application->name . ',')
            ->line('Your application for **' . $this->job->title . '** has been updated.')
            ->line('**New status:** ' . $label);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'jobs',
            'title' => 'Application Status Updated',
            'body' => 'Your application for "' . $this->job->title . '" is now ' . $this->application->status . '.',
            'action_url' => '/my-applications/' . $this->application->id,
            'action_text' => 'View Application',
            'application_id' => $this->application->id,
            'job_id' => $this->job->id,
            'new_status' => $this->application->status,
        ];
    }
}
