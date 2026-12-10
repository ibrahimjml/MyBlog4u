<?php

namespace App\Repositories\Eloquent;

use App\Models\BookmarkList;
use App\Models\User;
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
}
