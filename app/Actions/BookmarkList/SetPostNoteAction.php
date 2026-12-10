<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;

class SetPostNoteAction
{
    public function execute(BookmarkList $list, int $postId, ?string $note): void
    {
        $note = filled($note) ? trim($note) : null;

        $list->posts()->updateExistingPivot($postId, ['note' => $note]);
    }
}
