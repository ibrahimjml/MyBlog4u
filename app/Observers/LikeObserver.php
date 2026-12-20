<?php

namespace App\Observers;

use App\Events\PostLikedEvent;
use App\Models\Like;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\LikesNotification;
use App\Services\ClearCacheService;


class LikeObserver
{
    /**
     * Handle the Like "created" event.
     */
    public function created(Like $like): void
    {
      $like->load(['user','post.user']);
      app(ClearCacheService::class)->clearUserActivitiesCaches($like->user);
      event(new PostLikedEvent($like));
    }


public function deleted(Like $like): void
{

  $like->load(['user','post']);
  $post = $like->post;
  $liker = $like->user;
    app(ClearCacheService::class)->clearUserActivitiesCaches($liker);
    // Auto delete like notification for admin and poster
    $notifiableIds = User::where('is_admin', true)
        ->pluck('id')
        ->push($post->user_id); 

    Notification::deleteAndClearCache(
        Notification::where('type', LikesNotification::class)
            ->whereIn('notifiable_id', $notifiableIds)
            ->whereJsonContains('data->post_id', $post->id)
            ->whereJsonContains('data->user_id', $liker->id)
    );
}



}
