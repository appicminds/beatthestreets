<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProfileExportReadyNotification extends Notification
{
    public function __construct(private readonly array $exportData)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $json = json_encode($this->exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return (new MailMessage)
            ->subject('Your Beat the Streets Profile Export')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your profile export is ready. Find a full summary of your data below.')
            ->line('**Exported:** ' . $this->exportData['exported_at'])
            ->line('**Assessments completed:** ' . count($this->exportData['assessments']))
            ->line('**Donations:** ' . count($this->exportData['donations']))
            ->line('**Job applications:** ' . count($this->exportData['job_applications']))
            ->line('**Event registrations:** ' . count($this->exportData['event_registrations']))
            ->line('---')
            ->line('**Full export (JSON):**')
            ->line('```json')
            ->line($json)
            ->line('```')
            ->line('If you did not request this export, please contact support.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'account',
            'message' => 'Your profile export is ready. Check your email for the full data dump.',
            'exported_at' => $this->exportData['exported_at'],
        ];
    }
}
