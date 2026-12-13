<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Models\User;
use App\Services\ClearCacheService;

class SaveBookmarkListAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(User $user, BookmarkList $list): void
    {
        abort_if($list->isOwnedBy($user) || ! $list->is_public, 403, 'This list cannot be saved.');

        $list->savers()->syncWithoutDetaching([$user->id]);

        $this->cache->clearBookmarkListCaches($list->user_id, $list->list_id);
        $this->cache->clearBookmarkListCaches($user->id);
    }
}
