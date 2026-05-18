<?php

namespace App\Notifications\Donations;

use App\Models\Donation;
use App\Models\DonationSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecurringDonationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Donation $donation,
        public readonly DonationSubscription $subscription,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Recurring Donation Has Been Processed')
            ->greeting('Hi ' . ($this->donation->donor_name ?? $notifiable->name) . '!')
            ->line('Your ' . ucfirst(str_replace('_', ' ', $this->donation->frequency)) . ' donation of **$' . number_format($this->donation->amount, 2) . '** has been successfully processed.')
            ->line('Next billing period ends: **' . $this->subscription->current_period_end?->format('M d, Y') . '**')
            ->line('Thank you for your continued support of Beat the Streets!');
    }
}
