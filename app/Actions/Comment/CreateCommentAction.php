<?php

namespace App\Actions\Comment;

use App\DTOs\CreateCommentDTO;
use App\Events\CommentCreatedEvent;
use App\Events\MentionedUserEvent;
use App\Exceptions\CommentException;
use App\Models\Comment;
use App\Models\Post;
use App\Services\ClearCacheService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateCommentAction
{
    public function __construct(
        private SyncCommentMentionAction $syncMentioned,
        private ClearCacheService $clearCache,
    ) {
    }

    public function execute(Post $post, CreateCommentDTO $dto): Comment
    {
        if (! $post->allow_comments) {
            throw CommentException::commentDisabled();
        }

        try {
            return DB::transaction(function () use ($dto) {
                [$comment, $hasMentions] = $this->persist($dto);

                DB::afterCommit(function () use ($comment, $hasMentions) {
                    event(new CommentCreatedEvent($comment));

                    if ($hasMentions) {
                        event(new MentionedUserEvent($comment));
                    }
                });

                return $comment;
            });
        } catch (\Throwable $e) {
            Log::error('Error creating comment: '.$e->getMessage());

            throw $e;
        }
    }

    /**
     * Persist a comment, sync its mentions and refresh dependent caches.
     *
     * @return array{0: \App\Models\Comment, 1: bool}
     */
    public function persist(CreateCommentDTO $dto): array
    {
        $comment = Comment::create($dto->toArray());
        $hasMentions = $this->syncMentioned->execute($comment);

        $this->clearCache->clearPostCaches($comment->post);
        $this->clearCache->clearUserActivitiesCaches($comment->user);

        Comment::whereKey($comment->parent_id)->increment('replies_count');

        return [$comment, $hasMentions];
    }
}
