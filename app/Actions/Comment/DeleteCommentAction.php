<?php

namespace App\Actions\Comment;

use App\Actions\DeleteCommentNotificationAction;
use App\Actions\DeleteMentionNotificationAction;
use App\Models\Comment;
use App\Services\ClearCacheService;
use Illuminate\Support\Facades\Log;

class DeleteCommentAction
{
    public function __construct(
        private ClearCacheService $clearCache,
        private DeleteCommentNotificationAction $deleteCommentNotificationAction,
        private DeleteMentionNotificationAction $deleteMentionNotificationAction,
    ) {
    }

    public function execute(Comment $comment): void
    {
        try {
            $comment->delete();

            $this->clearCache->clearPostCaches($comment->post);
            $this->clearCache->clearUserActivitiesCaches($comment->user);

            Comment::whereKey($comment->parent_id)->decrement('replies_count');

            $this->deleteCommentNotificationAction->execute($comment);

            if ($comment->mentions()->exists()) {
                $comment->mentions()->detach();
                $this->deleteMentionNotificationAction->execute($comment);
            }
        } catch (\Throwable $e) {
            Log::error('Error deleting comment: '.$e->getMessage());

            throw $e;
        }
    }
}
