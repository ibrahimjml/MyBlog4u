<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Services\ClearCacheService;

class DetachPostFromListAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(BookmarkList $list, int $postId): void
    {
        $list->posts()->detach($postId);

        $this->cache->clearBookmarkListCaches($list->user_id, $list->list_id);
    }
}
