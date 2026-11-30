<?php

namespace App\Actions;

use App\Models\User;
use App\Services\ClearCacheService;

class RejectFollowRequestAction
{
    public function __construct(protected DeleteFollowRequestNotificationAction $deleteFollowRequestNotificationAction){}
    public function execute(User $authUser, User $follower): void
    {
      $authUser->pendingFollowers()->detach($follower->id);

      $cache = app(ClearCacheService::class);
      $cache->clearUserConnectionsCaches($authUser);
      $cache->clearUserConnectionsCaches($follower);

      $this->deleteFollowRequestNotificationAction->execute($authUser,$follower);
    }
}
