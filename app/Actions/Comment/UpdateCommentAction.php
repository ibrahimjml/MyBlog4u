<?php

namespace App\Actions\Comment;

use App\DTOs\CreateCommentDTO;
use App\Events\MentionedUserEvent;
use App\Models\Comment;
use App\Services\ClearCacheService;
use Illuminate\Support\Facades\Log;

class UpdateCommentAction
{
    public function __construct(
        private SyncCommentMentionAction $syncMentioned,
        private ClearCacheService $clearCache,
    ) {
    }

    public function execute(Comment $comment, CreateCommentDTO $dto): void
    {
        try {
            $comment->update($dto->toArray());

            $this->clearCache->clearPostCaches($comment->post);
            $this->clearCache->clearUserActivitiesCaches($comment->user);

            if ($this->syncMentioned->execute($comment)) {
                event(new MentionedUserEvent($comment));
            }
        } catch (\Throwable $e) {
            Log::error('Error updating comment: '.$e->getMessage());

            throw $e;
        }
    }
}
