<?php

namespace App\Actions\BookmarkList;

use App\DTOs\BookmarkList\BookmarkListData;
use App\Models\BookmarkList;

class UpdateBookmarkListAction
{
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

        return $list->refresh();
    }
}
