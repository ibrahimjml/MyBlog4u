<?php

namespace App\Repositories\Interfaces;

use App\Models\BookmarkList;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BookmarkListInterface
{
    /**
     * Get every list owned by the user with a post counter.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\BookmarkList>
     */
    public function libraryForUser(User $user): Collection;

    /**
     * Get the user's lists annotated with whether they contain the post.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\BookmarkList>
     */
    public function listsWithPostState(User $user, int $postId): Collection;

    /**
     * Paginate the published posts stored in a list.
     */
    public function paginateListPosts(BookmarkList $list, int $perPage): LengthAwarePaginator;
}
