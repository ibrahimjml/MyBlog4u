<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Models\User;
use App\Services\ClearCacheService;

class UnsaveBookmarkListAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(User $user, BookmarkList $list): void
    {
        $list->savers()->detach($user->id);

        $this->cache->clearBookmarkListCaches($list->user_id, $list->list_id);
        $this->cache->clearBookmarkListCaches($user->id);
    }
}
