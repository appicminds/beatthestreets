<?php

namespace App\Notifications\System;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class OnetSyncCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly array $stats)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'O*NET Sync Completed',
            'message' => "Created: {$this->stats['created']}, Updated: {$this->stats['updated']}, Failed: {$this->stats['failed']} of {$this->stats['total']} careers.",
            'stats' => $this->stats,
            'type' => 'onet_sync_completed',
        ];
    }
}
