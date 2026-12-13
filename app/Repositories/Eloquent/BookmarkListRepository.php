<?php

namespace App\Repositories\Eloquent;

use App\DTOs\User\ProfileListsDTO;
use App\Models\BookmarkList;
use App\Models\User;
use App\Queries\ProfileListQuery;
use App\Repositories\Interfaces\BookmarkListInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BookmarkListRepository implements BookmarkListInterface
{
    public function libraryForUser(User $user): Collection
    {
        return BookmarkList::query()
            ->where('user_id', $user->id)
            ->withCount('posts')
            ->orderBy('created_at')
            ->get();
    }

    public function savedListsForUser(User $user): Collection
    {
        return $user->savedBookmarkLists()
            ->where('bookmarklists.is_public', true)
            ->with(['user:id,username,name,avatar'])
            ->withCount(['posts', 'savers'])
            ->orderByDesc('bookmarklist_savings.created_at')
            ->get();
    }

    public function listsWithPostState(User $user, int $postId): Collection
    {
        return BookmarkList::query()
            ->where('user_id', $user->id)
            ->withCount('posts')
            ->withExists([
                'posts as contains_post' => fn ($query) => $query->where('posts.id', $postId),
            ])
            ->orderBy('created_at')
            ->get();
    }

    public function paginateListPosts(BookmarkList $list, int $perPage = 10): LengthAwarePaginator
    {
        return $list->posts()
            ->published()
            ->with([
                'user' => fn ($query) => $query->withCardCounts(),
                'hashtags',
                'categories:id,name,is_featured',
            ])
            ->withCount(['likes', 'totalcomments'])
            ->orderBy('bookmarklist_post.created_at', 'desc')
            ->paginate($perPage);
    }

    public function profileListsForUser(User $user, bool $includePrivate, ProfileListsDTO $dto): LengthAwarePaginator
    {
        $lists = $user->bookmarkLists()
            ->when(! $includePrivate, fn ($query) => $query->where('is_public', true))
            ->with('user:id,username,name,avatar')
            ->withCount(['posts', 'savers'])
            ->orderByDesc('is_public')
            ->orderBy('created_at')
            ->paginate($dto->perPage, ['*'], ProfileListsDTO::PAGE_NAME, $dto->page);

        ProfileListQuery::attachPreviewImages($lists->getCollection());

        return $lists;
    }

    public function publicListForUser(User $user, string $slug): ?BookmarkList
    {
        return $user->bookmarkLists()
            ->where('slug', $slug)
            ->where('is_public', true)
            ->withCount(['posts', 'savers'])
            ->first();
    }

    public function isSavedByUser(User $user, BookmarkList $list): bool
    {
        return $list->savers()->whereKey($user->id)->exists();
    }

}
