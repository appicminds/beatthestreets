<?php

namespace App\Notifications\Assessments;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AIQuotaWarningNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $monthlyTokensUsed,
        public readonly int $monthlyBudget,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $usedPct = round(($this->monthlyTokensUsed / max($this->monthlyBudget, 1)) * 100, 1);
        $usedFmt = number_format($this->monthlyTokensUsed);
        $budgetFmt = number_format($this->monthlyBudget);

        return (new MailMessage)
            ->subject('⚠️ OpenAI Token Budget Warning')
            ->greeting('Heads up!')
            ->line("Your OpenAI token usage has reached **{$usedPct}%** of the monthly budget.")
            ->line("Used: **{$usedFmt}** / {$budgetFmt} tokens this month.")
            ->line('Consider reviewing usage or increasing the budget before the month resets.')
            ->action('View CMS Dashboard', url('/cms'));
    }

    public function toArray(object $notifiable): array
    {
        $usedPct = round(($this->monthlyTokensUsed / max($this->monthlyBudget, 1)) * 100, 1);

        return [
            'category' => 'system',
            'title' => 'AI Token Budget Warning',
            'body' => "OpenAI token usage is at {$usedPct}% of monthly budget.",
            'action_url' => '/cms',
            'action_text' => 'View Dashboard',
            'monthly_tokens_used' => $this->monthlyTokensUsed,
            'monthly_budget' => $this->monthlyBudget,
            'usage_percentage' => $usedPct,
        ];
    }
}
