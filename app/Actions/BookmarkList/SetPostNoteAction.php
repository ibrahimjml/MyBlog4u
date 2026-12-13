<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Services\ClearCacheService;

class SetPostNoteAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(BookmarkList $list, int $postId, ?string $note): void
    {
        $note = filled($note) ? trim($note) : null;

        $list->posts()->updateExistingPivot($postId, ['note' => $note]);

        $this->cache->clearBookmarkListCaches($list->user_id, $list->list_id);
    }
}
