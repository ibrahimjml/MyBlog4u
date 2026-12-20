<?php

namespace App\Actions;

use App\Models\Notification;
use App\Models\User;
use App\Notifications\FollowAcceptNotification;

class DeleteFollowAcceptNotificationAction
{
    public static function execute(User $authUser, User $follower): void
    {
      Notification::deleteAndClearCache(
            Notification::where('type', FollowAcceptNotification::class)
            ->where('notifiable_id', $follower->id)
            ->whereJsonContains('data->follower_id', $authUser->id)
            ->whereJsonContains('data->status', 'accepted')
      );
    }
}
