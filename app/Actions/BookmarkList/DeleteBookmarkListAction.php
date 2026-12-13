<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Services\ClearCacheService;

class DeleteBookmarkListAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(BookmarkList $list): void
    {
        abort_if($list->isDefault(), 422, 'The default reading list cannot be deleted.');

        $userId = $list->user_id;
        $listId = $list->list_id;

        $list->delete();

        $this->cache->clearBookmarkListCaches($userId, $listId);
    }
}
