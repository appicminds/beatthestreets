<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AccountReactivatedNotification;
use App\Notifications\RoleChangedNotification;
use App\Notifications\AccountDeactivatedNotification;

class UserService
{
    public function updateUser(User $user, array $data): User
    {
        $originalStatus = $user->is_active;
        $originalRoles = $user->getRoleNames()->toArray();

        $user->update($data);

        if (isset($data['is_active']) && $originalStatus != $data['is_active']) {
            if ($data['is_active']) {
                Notification::send($user, new AccountReactivatedNotification());
            } else {
                Notification::send($user, new AccountDeactivatedNotification());
            }
        }

        if (isset($data['roles'])) {
            $newRoles = is_array($data['roles']) ? $data['roles'] : [$data['roles']];
            if (count(array_diff($originalRoles, $newRoles)) > 0 || count(array_diff($newRoles, $originalRoles)) > 0) {
                $user->syncRoles($newRoles);
                Notification::send($user, new RoleChangedNotification($user->getRoleNames()->toArray()));
            }
        }

        return $user;
    }
}
