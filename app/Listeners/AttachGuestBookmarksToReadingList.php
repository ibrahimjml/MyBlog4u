<?php

namespace App\Listeners;

use App\Actions\BookmarkList\AttachPostToListAction;
use App\Actions\BookmarkList\EnsureDefaultBookmarkListAction;
use App\Events\GuestBookmarksMigrationEvent;
use Illuminate\Support\Facades\DB;

class AttachGuestBookmarksToReadingList
{
    public function __construct(
        private readonly AttachPostToListAction $attachPost,
        private readonly EnsureDefaultBookmarkListAction $ensureDefault,
    ) {}

    public function handle(GuestBookmarksMigrationEvent $event): void
    {
        if ($event->postIds === []) {
            return;
        }

        $list = $this->ensureDefault->execute($event->user);

        DB::transaction(function () use ($event, $list) {
            foreach ($event->postIds as $postId) {
                $this->attachPost->execute($list, (int) $postId);
            }
        });
    }
}
