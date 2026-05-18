<?php

namespace App\Notifications\Donations;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StripeWebhookFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly string $errorMessage)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('[Alert] Stripe Webhook Processing Failed')
            ->greeting('Hello Admin,')
            ->line('A Stripe webhook event failed to process.')
            ->line('**Error:** ' . $this->errorMessage)
            ->line('Please check the Stripe dashboard and server logs for further details.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'system',
            'title' => 'Stripe Webhook Failed',
            'body' => 'Stripe webhook error: ' . $this->errorMessage,
            'action_url' => null,
            'action_text' => null,
        ];
    }
}
