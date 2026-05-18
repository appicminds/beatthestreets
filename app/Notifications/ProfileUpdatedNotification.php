<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class ProfileUpdatedNotification extends Notification
{
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'account',
            'message' => 'Your profile has been updated successfully.',
        ];
    }
}
