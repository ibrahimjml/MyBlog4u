<?php

namespace App\Actions\Blog;

use App\Models\Post;
use Illuminate\Support\Facades\Log;

class RestorePostAction
{
    public function execute(Post $post): bool
    {
        if ($post->trashed_at === null) {
            return false;
        }

        try {
            $post->forceFill(['trashed_at' => null])->save();

            return true;
        } catch (\Throwable $e) {
            Log::error('Error restoring post ID '.$post->id.': '.$e->getMessage());

            return false;
        }
    }
}
