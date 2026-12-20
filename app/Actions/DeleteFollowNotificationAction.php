<?php

namespace App\Actions;

use App\Models\Notification;
use App\Models\User;
use App\Notifications\FollowersNotification;

class DeleteFollowNotificationAction
{
  public function execute(User $follower, User $user): void
  {
    $notifiableIds = User::where('is_admin', true)
      ->pluck('id')
      ->push($user->id)
      ->unique();

    Notification::deleteAndClearCache(
      Notification::where('type', FollowersNotification::class)
        ->whereIn('notifiable_id', $notifiableIds)
        ->whereJsonContains('data->follower_id', $follower->id)
    );
  }
}
