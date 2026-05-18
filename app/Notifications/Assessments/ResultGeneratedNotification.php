<?php

namespace App\Notifications\Assessments;

use App\Models\AssessmentResult;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResultGeneratedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly AssessmentResult $result)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Broadcast on the user's private channel so the frontend can re-fetch
     * the result as soon as AI generation finishes.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        $deckName = $this->result->attempt->deck->title ?? 'Assessment';

        return new BroadcastMessage([
            'category' => 'assessments',
            'title' => 'Your results are ready!',
            'body' => "Your {$deckName} results have been generated.",
            'attempt_id' => $this->result->attempt->public_id ?? null,
            'share_token' => $this->result->share_token,
            'action_url' => '/assessments/' . ($this->result->attempt->deck->slug ?? '') . '/result',
            'action_text' => 'View Results',
        ]);
    }

    public function toArray(object $notifiable): array
    {
        $deckName = $this->result->attempt->deck->title ?? 'Assessment';

        return [
            'category' => 'assessments',
            'title' => 'Your results are ready!',
            'body' => "Your {$deckName} results have been generated.",
            'action_url' => '/assessments/' . ($this->result->attempt->deck->slug ?? '') . '/result',
            'action_text' => 'View Results',
            'attempt_id' => $this->result->attempt->public_id ?? null,
            'share_token' => $this->result->share_token,
        ];
    }
}
