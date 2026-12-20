<?php

namespace App\Actions;

use App\Models\Notification;
use App\Models\Post;
use App\Notifications\FollowingPostCreatedNotification;

class DeletePostNotificationsAction
{
    public function execute(Post $post): void
    {
        Notification::deleteAndClearCache(
            Notification::where('type', FollowingPostCreatedNotification::class)
                ->whereJsonContains('data->postedby_id', $post->user_id)
                ->whereJsonContains('data->post_id', $post->id)
        );
    }
}
