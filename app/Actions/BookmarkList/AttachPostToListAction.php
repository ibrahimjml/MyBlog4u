<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Models\Post;

class AttachPostToListAction
{
    public function execute(BookmarkList $list, int $postId): void
    {
        if (! Post::query()->whereKey($postId)->exists()) {
            return;
        }

        if ($list->posts()->whereKey($postId)->exists()) {
            return;
        }

        $list->posts()->attach($postId);
    }
}
