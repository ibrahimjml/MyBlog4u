<?php

namespace App\Actions\Blog;

use App\Enums\PostStatus;
use App\Events\PostCreatedEvent;
use App\Jobs\SendPostModerationWhatsappJob;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PublishScheduledPostAction
{
    public function __construct(
        private ResolvePostStatusAction $resolveStatusAction,
    ) {
    }

    public function execute(Post $post): ?Post
    {
        $published = DB::transaction(function () use ($post) {
            $locked = Post::query()
                ->whereKey($post->getKey())
                ->lockForUpdate()
                ->first();

            if (
                ! $locked
                || $locked->status !== PostStatus::SCHEDULED
                || ! $locked->scheduled_at
                || $locked->scheduled_at->isFuture()
            ) {
                return null;
            }

            $status = $this->resolveStatusAction->handle(PostStatus::PUBLISHED, $locked->user);

            $locked->status = $status;
            $locked->scheduled_at = null;
            $locked->published_at = $status === PostStatus::PUBLISHED ? now() : null;
            $locked->save();

            return $locked;
        });

        if (! $published) {
            return null;
        }

        if ($published->status === PostStatus::PUBLISHED) {
            try {
                event(new PostCreatedEvent($published));
            } catch (\Throwable $e) {
                Log::error('PostCreatedEvent failed for scheduled post ID '.$published->id.': '.$e->getMessage());
            }
        } elseif (n8n_webhook_enabled()) {
            dispatch(new SendPostModerationWhatsappJob($published));
        }

        return $published;
    }
}
