<?php

namespace App\Notifications\Jobs;

use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewJobPostedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Job $job)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Job Posted: ' . $this->job->title)
            ->greeting('Hello!')
            ->line('A new job has been posted on Beat the Streets.')
            ->line('**' . $this->job->title . '**')
            ->line('Type: ' . $this->job->type . ' | Location: ' . ($this->job->location ?? 'N/A'))
            ->action('View Job', url('/jobs/' . $this->job->slug));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'jobs',
            'title' => 'New Job Posted',
            'body' => 'A new job "' . $this->job->title . '" has been posted.',
            'action_url' => '/jobs/' . $this->job->slug,
            'action_text' => 'View Job',
            'job_id' => $this->job->id,
            'job_slug' => $this->job->slug,
        ];
    }
}
