<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Models\Post;
use App\Services\ClearCacheService;

class AttachPostToListAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(BookmarkList $list, int $postId): void
    {
        if (! Post::query()->whereKey($postId)->exists()) {
            return;
        }

        if ($list->posts()->whereKey($postId)->exists()) {
            return;
        }

        $list->posts()->attach($postId);

        $this->cache->clearBookmarkListCaches($list->user_id, $list->list_id);
    }
}
