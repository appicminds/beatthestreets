<?php

namespace App\Notifications\System;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OnetSyncFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly string $errorMessage)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->error()
            ->subject('O*NET Sync Failed')
            ->greeting('Alert: O*NET Sync Failed')
            ->line('The scheduled O*NET career sync encountered an error.')
            ->line('**Error:** ' . $this->errorMessage)
            ->line('Please check the application logs and retry the sync from the CMS.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'O*NET Sync Failed',
            'message' => 'The O*NET career sync failed: ' . $this->errorMessage,
            'error' => $this->errorMessage,
            'type' => 'onet_sync_failed',
        ];
    }
}
