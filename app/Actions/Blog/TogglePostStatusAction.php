<?php

namespace App\Actions\Blog;

use App\Enums\PostStatus;
use App\Events\PostCreatedEvent;
use App\Jobs\SendPostModerationWhatsappJob;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TogglePostStatusAction
{
    public function __construct(
        private ResolvePostStatusAction $resolveStatusAction,
    ) {}

    public function execute(Post $post): ?Post
    {
        $updated = DB::transaction(function () use ($post) {
            $locked = Post::query()
                ->whereKey($post->getKey())
                ->lockForUpdate()
                ->first();

            $intent = $locked?->status->toggleIntent();

            if (! $locked || ! $intent) {
                return null;
            }

            $status = $this->resolveStatusAction->handle($intent, $locked->user);

            $locked->status = $status;
            $locked->scheduled_at = null;
            $locked->banned_at = null;
            $locked->published_at = $status === PostStatus::PUBLISHED ? now() : null;
            $locked->save();

            return $locked;
        });

        if (! $updated) {
            return null;
        }

        if ($updated->status === PostStatus::PUBLISHED) {
            try {
                event(new PostCreatedEvent($updated));
            } catch (\Throwable $e) {
                Log::error('PostCreatedEvent failed for toggled post ID '.$updated->id.': '.$e->getMessage());
            }
        } elseif ($updated->status === PostStatus::PENDING && n8n_webhook_enabled()) {
            dispatch(new SendPostModerationWhatsappJob($updated));
        }

        return $updated;
    }
}
