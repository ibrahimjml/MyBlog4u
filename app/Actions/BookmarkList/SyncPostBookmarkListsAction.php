<?php

namespace App\Actions\BookmarkList;

use App\Models\Post;
use App\Models\User;
use App\Services\ClearCacheService;
use Illuminate\Support\Facades\DB;

class SyncPostBookmarkListsAction
{
    public function __construct(private ClearCacheService $cache) {}

    /**
     * Replace the set of the user's lists a post belongs to, preserving notes.
     *
     * @param  array<int, string>  $listUuids
     */
    public function execute(User $user, int $postId, array $listUuids): void
    {
        $ownedIds = $user->bookmarkLists()->pluck('list_id');

        $targetIds = $user->bookmarkLists()
            ->whereIn('uuid', $listUuids)
            ->pluck('list_id');

        DB::transaction(function () use ($postId, $ownedIds, $targetIds) {
            $existingIds = DB::table('bookmarklist_post')
                ->where('post_id', $postId)
                ->whereIn('list_id', $ownedIds)
                ->pluck('list_id');

            $toDetach = $existingIds->diff($targetIds);

            if ($toDetach->isNotEmpty()) {
                DB::table('bookmarklist_post')
                    ->where('post_id', $postId)
                    ->whereIn('list_id', $toDetach)
                    ->delete();
            }

            $toAttach = $targetIds->diff($existingIds);

            if ($toAttach->isEmpty() || ! Post::query()->whereKey($postId)->exists()) {
                return;
            }

            $timestamp = now();

            DB::table('bookmarklist_post')->insert(
                $toAttach->map(fn ($listId) => [
                    'list_id' => $listId,
                    'post_id' => $postId,
                    'note' => null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ])->all()
            );
        });

        $this->cache->clearBookmarkListCaches($user->id);
    }
}
