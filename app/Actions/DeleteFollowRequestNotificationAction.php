<?php

namespace App\Actions;

use App\Models\Notification;
use App\Models\User;
use App\Notifications\FollowersNotification;

class DeleteFollowRequestNotificationAction
{
    public function execute(User $authUser, User $follower): void
    {
      Notification::deleteAndClearCache(
            Notification::where('type', FollowersNotification::class)
            ->where('notifiable_id', $authUser->id)
            ->whereJsonContains('data->follower_id', $follower->id)
            ->whereJsonContains('data->status', 'private')
      );
    }
}
