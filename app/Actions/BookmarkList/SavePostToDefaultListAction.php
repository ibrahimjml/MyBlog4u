<?php

namespace App\Actions\BookmarkList;

use App\Models\BookmarkList;
use App\Models\User;

class SavePostToDefaultListAction
{
    public function __construct(
        private readonly EnsureDefaultBookmarkListAction $ensureDefault,
        private readonly AttachPostToListAction $attachPost,
    ) {}

    public function execute(User $user, int $postId): BookmarkList
    {
        $list = $this->ensureDefault->execute($user);

        $this->attachPost->execute($list, $postId);

        return $list;
    }
}
