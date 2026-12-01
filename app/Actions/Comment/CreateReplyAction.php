<?php

namespace App\Actions\Comment;

use App\DTOs\CreateCommentDTO;
use App\Events\MentionedUserEvent;
use App\Events\ReplyCommentEvent;
use App\Exceptions\CommentReplyException;
use App\Models\Comment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateReplyAction
{
    private const MAX_REPLY_ALLOW = 3;

    public function __construct(
        private CreateCommentAction $createCommentAction
    ){}

    public function execute(Comment $parent, CreateCommentDTO $dto): Comment
    {
        if ($parent->user_id === $dto->userId && $parent->parent_id !== null) {
            throw CommentReplyException::ownSelfReply();
        }

        if (Comment::where('parent_id', $parent->id)->count() >= self::MAX_REPLY_ALLOW) {
            throw CommentReplyException::maxRepliesAllowed(self::MAX_REPLY_ALLOW);
        }

        if (Comment::where('user_id', $dto->userId)->where('parent_id', $parent->id)->exists()) {
            throw CommentReplyException::replyOnlyOnce();
        }

        try {
            return DB::transaction(function () use ($parent, $dto) {
                [$reply, $hasMentions] = $this->createCommentAction->persist($dto);

                DB::afterCommit(function () use ($parent, $reply, $hasMentions) {
                    event(new ReplyCommentEvent($parent, $reply, $reply->user));

                    if ($hasMentions) {
                        event(new MentionedUserEvent($reply));
                    }
                });

                return $reply;
            });
        } catch (\Throwable $e) {
            Log::error('Error creating reply: '.$e->getMessage());

            throw $e;
        }
    }
}
