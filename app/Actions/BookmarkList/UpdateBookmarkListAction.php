<?php

namespace App\Actions\BookmarkList;

use App\DTOs\BookmarkList\BookmarkListData;
use App\Models\BookmarkList;
use App\Services\ClearCacheService;

class UpdateBookmarkListAction
{
    public function __construct(private ClearCacheService $cache) {}

    public function execute(BookmarkList $list, BookmarkListData $data): BookmarkList
    {
        $attributes = [
            'description' => $data->description,
            'is_public' => $data->isPublic,
        ];

        if (! $list->isDefault()) {
            $attributes['name'] = $data->name;
        }

        $list->update($attributes);

        $this->cache->clearBookmarkListCaches($list->user_id, $list->list_id);

        return $list->refresh();
    }
}
