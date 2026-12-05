<?php

namespace App\Actions\Blog;

use App\Actions\DeletePostNotificationsAction;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PurgePostAction
{
    public function __construct(
        private DeletePostImageAction $deletePostImageAction,
        private DeletePostNotificationsAction $deletePostNotificationsAction,
        private DeleteEmbeddedPostAction $deleteEmbeddedPostAction,
    ) {
    }

    public function execute(Post $post): bool
    {
        try {
            DB::transaction(function () use ($post) {
                $this->deletePostImageAction->execute($post);
                $this->deletePostNotificationsAction->execute($post);
                $this->deleteEmbeddedPostAction->execute($post);

                $post->delete();
            });

            return true;
        } catch (\Throwable $e) {
            Log::error('Error purging post ID '.$post->id.': '.$e->getMessage());

            return false;
        }
    }
}
