<?php

namespace App\Notifications\Donations;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewDonationAdminNotification extends Notification implements ShouldQueue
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
        $donorLabel = $this->donation->is_anonymous
            ? 'Anonymous donor'
            : ($this->donation->donor_name ?? 'Unknown') . ' (' . $this->donation->donor_email . ')';

        return (new MailMessage)
            ->subject('New Donation Received — $' . number_format($this->donation->amount, 2))
            ->greeting('Hello Admin,')
            ->line('A new donation has been received.')
            ->line('**Amount:** $' . number_format($this->donation->amount, 2))
            ->line('**Frequency:** ' . ucfirst(str_replace('_', ' ', $this->donation->frequency)))
            ->line('**Donor:** ' . $donorLabel)
            ->action('View Donations', route('cms.donations.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'donations',
            'title' => 'New Donation Received',
            'body' => '$' . number_format($this->donation->amount, 2) . ' donation from '
                . ($this->donation->is_anonymous ? 'Anonymous' : ($this->donation->donor_name ?? 'Unknown')),
            'action_url' => '/cms/donations',
            'action_text' => 'View Donations',
            'donation_id' => $this->donation->id,
        ];
    }
}
