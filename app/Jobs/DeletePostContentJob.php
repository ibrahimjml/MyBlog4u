<?php

namespace App\Jobs;

use App\Actions\Blog\PurgePostAction;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeletePostContentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public int $postId)
    {
    }

    public function handle(PurgePostAction $purgePostAction): void
    {
        $post = Post::find($this->postId);

        if (! $post || $post->trashed_at === null) {
            return;
        }

        $rescueEndsAt = $post->trashed_at->copy()->addSeconds(Post::RESCUE_FOR_SECONDS);

        if ($rescueEndsAt->isFuture()) {
            $delay = max(1, $rescueEndsAt->getTimestamp() - now()->getTimestamp());
            $this->release($delay);
            return;
        }

        $purgePostAction->execute($post);
    }
}
