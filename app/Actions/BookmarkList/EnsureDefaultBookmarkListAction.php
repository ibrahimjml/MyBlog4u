<?php

namespace App\Actions\BookmarkList;

use App\Enums\BookmarkList\DefaultBookmarkList;
use App\Models\BookmarkList;
use App\Models\User;

class EnsureDefaultBookmarkListAction
{
    public function execute(User $user): BookmarkList
    {
        $default = DefaultBookmarkList::default();

        return $user->bookmarkLists()->firstOrCreate(
            ['slug' => $default->slug()],
            [
                'name' => $default->name(),
                'description' => null,
                'is_public' => false,
            ]
        );
    }
}
