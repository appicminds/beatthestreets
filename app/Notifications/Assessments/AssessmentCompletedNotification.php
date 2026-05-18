<?php

namespace App\Notifications\Assessments;

use App\Models\AssessmentAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssessmentCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly AssessmentAttempt $attempt,
        public readonly bool $isAdmin = false,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $deckName = $this->attempt->deck->title ?? 'Assessment';
        $userName = $this->attempt->user->name ?? 'A user';

        if ($this->isAdmin) {
            return (new MailMessage)
                ->subject("Assessment Completed — {$deckName}")
                ->greeting('Hello!')
                ->line("{$userName} has completed the **{$deckName}** assessment.")
                ->line('Their AI-generated results are being processed now.')
                ->action('View in CMS', url('/cms/assessments'));
        }

        return (new MailMessage)
            ->subject("You completed the {$deckName}!")
            ->greeting('Great work, ' . ($notifiable->name ?? 'there') . '!')
            ->line("You've just completed the **{$deckName}** assessment.")
            ->line('Your personalised results are being generated — this usually takes under a minute.')
            ->action('View Your Results', url('/assessments/' . $this->attempt->deck->slug . '/result'));
    }

    public function toArray(object $notifiable): array
    {
        $deckName = $this->attempt->deck->title ?? 'Assessment';

        if ($this->isAdmin) {
            return [
                'category' => 'assessments',
                'title' => 'Assessment Completed',
                'body' => ($this->attempt->user->name ?? 'A user') . " completed the {$deckName}.",
                'action_url' => '/cms/assessments',
                'action_text' => 'View in CMS',
                'attempt_id' => $this->attempt->public_id,
                'deck_type' => $this->attempt->deck->type ?? null,
            ];
        }

        return [
            'category' => 'assessments',
            'title' => 'Assessment Completed!',
            'body' => "You completed the {$deckName}. Your results are being generated…",
            'action_url' => '/assessments/' . ($this->attempt->deck->slug ?? '') . '/result',
            'action_text' => 'View Results',
            'attempt_id' => $this->attempt->public_id,
            'deck_type' => $this->attempt->deck->type ?? null,
        ];
    }
}
