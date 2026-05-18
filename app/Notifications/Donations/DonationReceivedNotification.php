<?php

namespace App\Notifications\Donations;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonationReceivedNotification extends Notification implements ShouldQueue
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
            ->subject('Thank You for Your Donation!')
            ->greeting('Hi ' . ($this->donation->donor_name ?? $notifiable->name) . '!')
            ->line('We have received your donation of **$' . number_format($this->donation->amount, 2) . '**.')
            ->line('Frequency: **' . ucfirst(str_replace('_', ' ', $this->donation->frequency)) . '**')
            ->line('Your generosity helps us continue our mission to empower youth through opportunity.')
            ->line('Thank you for supporting Beat the Streets!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'donations',
            'title' => 'Donation Received',
            'body' => 'Your donation of $' . number_format($this->donation->amount, 2) . ' has been received.',
            'action_url' => '/donations/history',
            'action_text' => 'View History',
            'donation_id' => $this->donation->id,
        ];
    }
}
