<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Services\ClearCacheService;

class ClearListPostsAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(BookmarkList $list): void
    {
        $list->posts()->detach();

        $this->cache->clearBookmarkListCaches($list->user_id, $list->list_id);
    }
}
