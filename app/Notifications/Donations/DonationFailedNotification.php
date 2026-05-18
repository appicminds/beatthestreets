<?php

namespace App\Notifications\Donations;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonationFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Donation $donation)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Donation Payment Failed')
            ->greeting('Hi ' . ($this->donation->donor_name ?? $notifiable->name) . ',')
            ->line('Unfortunately, your donation payment of **$' . number_format($this->donation->amount, 2) . '** could not be processed.')
            ->line('Please check your payment details and try again.')
            ->line('If you need assistance, please contact our support team.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'donations',
            'title' => 'Donation Payment Failed',
            'body' => 'Your donation payment of $' . number_format($this->donation->amount, 2) . ' failed.',
            'action_url' => null,
            'action_text' => null,
            'donation_id' => $this->donation->id,
        ];
    }
}
