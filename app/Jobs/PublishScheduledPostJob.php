<?php

namespace App\Jobs;

use App\Actions\Blog\PublishScheduledPostAction;
use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

class PublishScheduledPostJob implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 0;

    public int $maxExceptions = 3;

    public int $uniqueFor = 3600;

    public function __construct(public int $postId)
    {
    }

    public function uniqueId(): string
    {
        return (string) $this->postId;
    }

    public function middleware(): array
    {
        return [
            new WithoutOverlapping('publish-scheduled-post:'.$this->postId, 5, 300),
            new RateLimited('scheduled-post-publishing'),
        ];
    }

    public function handle(PublishScheduledPostAction $action): void
    {
        $post = Post::find($this->postId);

        if (
            ! $post
            || $post->status !== PostStatus::SCHEDULED
            || ! $post->scheduled_at
            || $post->scheduled_at->isFuture()
        ) {
            return;
        }

        $action->execute($post);
    }
}
