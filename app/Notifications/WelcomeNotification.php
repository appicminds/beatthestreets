<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{

    public function __construct()
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to BeatStreet!')
            ->line('Hi ' . $notifiable->name . ',')
            ->line('Welcome to BeatStreet! We are excited to have you on board.')
            ->line('You can now start exploring our platform.')
            ->action('Go to Dashboard', url('/'))
            ->line('Thank you for joining us!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
