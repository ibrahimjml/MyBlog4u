<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;

class DeleteBookmarkListAction
{
    public function execute(BookmarkList $list): void
    {
        abort_if($list->isDefault(), 422, 'The default reading list cannot be deleted.');

        $list->delete();
    }
}
