<?php

namespace App\Actions\Blog;

use App\Jobs\DeletePostContentJob;
use App\Models\Post;
use Illuminate\Support\Facades\Log;

class DeletePostAction
{
    /**
     * Mark the post as trashed and queue its permanent removal after the rescue window ended.
     */
    public function execute(Post $post): ?Post
    {
        try {
            $post->forceFill(['trashed_at' => now()])->save();

            DeletePostContentJob::dispatch($post->getKey())
                ->delay(now()->addSeconds(Post::RESCUE_FOR_SECONDS));

            return $post->refresh();
        } catch (\Throwable $e) {
            Log::error('Error trashing post ID '.$post->id.': '.$e->getMessage());
            return null;
        }
    }
}
