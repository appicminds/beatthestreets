<?php

namespace App\Notifications\System;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactFormSubmittedAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactSubmission $submission)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->submission->subject ?? 'No subject';
        $message = $this->submission->message;
        $preview = strlen($message) > 200 ? substr($message, 0, 200) . '…' : $message;
        $cmsUrl = rtrim(config('app.url'), '/') . '/cms/contacts';

        return (new MailMessage)
            ->subject("New Contact Form Submission – {$subject}")
            ->greeting('Hello!')
            ->line('A new contact form submission has been received.')
            ->line("**From:** {$this->submission->name} ({$this->submission->email})")
            ->line("**Subject:** {$subject}")
            ->line("**Message:** {$preview}")
            ->action('View in CMS', $cmsUrl)
            ->line('Please respond at your earliest convenience.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'contact_submission',
            'title' => 'New Contact Form Submission',
            'message' => "From {$this->submission->name}: " . substr($this->submission->message, 0, 120),
            'submission_id' => $this->submission->id,
            'url' => '/cms/contacts',
        ];
    }
}
