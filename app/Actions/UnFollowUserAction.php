<?php

namespace App\Actions;

use App\Models\User;
use App\Services\ClearCacheService;

class UnFollowUserAction
{
    public function __construct(protected DeleteFollowNotificationAction $deleteNotification) {}
    public function execute(User $follower, User $user): void
    {
      $follower->allFollowings()->detach($user->id);

      $cache = app(ClearCacheService::class);
      $cache->clearUserConnectionsCaches($follower);
      $cache->clearUserConnectionsCaches($user);

      $this->deleteNotification->execute($follower, $user);
    }
}
