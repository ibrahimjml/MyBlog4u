<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;

class ClearListPostsAction
{
    public function execute(BookmarkList $list): void
    {
        $list->posts()->detach();
    }
}
