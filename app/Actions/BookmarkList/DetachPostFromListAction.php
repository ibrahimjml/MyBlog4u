<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;

class DetachPostFromListAction
{
    public function execute(BookmarkList $list, int $postId): void
    {
        $list->posts()->detach($postId);
    }
}
