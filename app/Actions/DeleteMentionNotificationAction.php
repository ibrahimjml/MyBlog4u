<?php

namespace App\Actions;

use App\Models\Comment;
use App\Models\Notification;
use App\Notifications\SendMentionedUsersNotification;

class DeleteMentionNotificationAction
{
    public function execute(Comment $comment)
    {
      Notification::deleteAndClearCache(
        Notification::where('type', SendMentionedUsersNotification::class)
          ->whereJsonContains('data->comment_id', $comment->id)
      );
    }
}
