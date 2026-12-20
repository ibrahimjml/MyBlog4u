<?php

namespace App\Actions;

use App\Models\Comment;
use App\Models\Notification;
use App\Notifications\CommentNotification;
use App\Notifications\RepliedCommentNotification;

class DeleteCommentNotificationAction
{
    public function execute(Comment $comment)
    {
      // auto delete comment when get deleted
    Notification::deleteAndClearCache(
      Notification::where('type', CommentNotification::class)
        ->whereJsonContains('data->comment_id', $comment->id)
    );

    // auto delete reply notification if replier deleted his reply
    Notification::deleteAndClearCache(
      Notification::where('type', RepliedCommentNotification::class)
        ->whereJsonContains('data->reply_id', $comment->id)
        ->orWhereJsonContains('data->comment_id', $comment->id)
    );
    }
}
