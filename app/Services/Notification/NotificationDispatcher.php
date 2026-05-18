<?php

namespace App\Services\Notification;

use App\Models\NotificationPreference;
use App\Models\NotificationTemplate;
use App\Models\User;
use Illuminate\Notifications\Notification;

class NotificationDispatcher
{
    /**
     * Dispatch a notification to a user, respecting their channel preferences.
     *
     * @param  User         $user
     * @param  Notification $notification  Must implement getCategory() and channelData()
     * @param  string       $category      e.g. 'system', 'jobs', 'events', 'donations', 'assessments'
     */
    public function dispatch(User $user, Notification $notification, string $category = 'system'): void
    {
        $channels = $this->resolveChannels($user, $category);

        if (empty($channels)) {
            return;
        }

        $user->notify($notification->via($channels));
    }

    /**
     * Dispatch to multiple users at once.
     */
    public function dispatchToMany(iterable $users, Notification $notification, string $category = 'system'): void
    {
        foreach ($users as $user) {
            $this->dispatch($user, $notification, $category);
        }
    }

    /**
     * Dispatch to all active users with the given role.
     */
    public function dispatchToRole(string $role, Notification $notification, string $category = 'system'): void
    {
        $users = User::whereIsActive(true)->role($role)->get();
        $this->dispatchToMany($users, $notification, $category);
    }

    /**
     * Resolve which channels are enabled for this user + category.
     * Falls back to all channels if no preference record exists.
     */
    public function resolveChannels(User $user, string $category): array
    {
        $pref = NotificationPreference::where('user_id', $user->id)
            ->where('category', $category)
            ->first();

        if (!$pref) {
            return ['mail', 'database', 'broadcast'];
        }

        $channels = [];
        if ($pref->via_mail)
            $channels[] = 'mail';
        if ($pref->via_database)
            $channels[] = 'database';
        if ($pref->via_broadcast)
            $channels[] = 'broadcast';

        return $channels;
    }

    /**
     * Render a notification template with the given variable data.
     */
    public function renderTemplate(string $key, array $data = []): ?NotificationTemplate
    {
        $template = NotificationTemplate::where('key', $key)
            ->where('is_active', true)
            ->first();

        return $template;
    }
}

