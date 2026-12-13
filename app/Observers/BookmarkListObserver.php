<?php

namespace App\Observers;

use App\Models\BookmarkList;
use App\Services\ClearCacheService;

class BookmarkListObserver
{
    public function created(BookmarkList $list): void
    {
        $this->clear($list);
    }

    public function updated(BookmarkList $list): void
    {
        $this->clear($list);
    }

    public function deleted(BookmarkList $list): void
    {
        $this->clear($list);
    }

    private function clear(BookmarkList $list): void
    {
        app(ClearCacheService::class)->clearBookmarkListCaches($list->user_id, $list->list_id);
    }
}
