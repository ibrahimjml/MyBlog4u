<?php

namespace App\Actions\BookmarkList;

use App\Enums\BookmarkList\DefaultBookmarkList;
use App\Models\BookmarkList;
use App\Models\User;
use App\Services\ClearCacheService;

class EnsureDefaultBookmarkListAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(User $user): BookmarkList
    {
        $default = DefaultBookmarkList::default();

        $list = $user->bookmarkLists()->firstOrCreate(
            ['slug' => $default->slug()],
            [
                'name' => $default->name(),
                'description' => null,
                'is_public' => false,
            ]
        );

        if ($list->wasRecentlyCreated) {
            $this->cache->clearBookmarkListCaches($user->id);
        }

        return $list;
    }
}
