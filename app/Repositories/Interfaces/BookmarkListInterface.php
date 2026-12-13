<?php

namespace App\Repositories\Interfaces;

use App\DTOs\User\ProfileListsDTO;
use App\Models\BookmarkList;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BookmarkListInterface
{
    /**
     * Get every list owned by the user with a post counter.
     *
     * @return Collection<int, BookmarkList>
     */
    public function libraryForUser(User $user): Collection;

    /**
     * Get the public lists the user has saved from other curators.
     *
     * @return Collection<int, BookmarkList>
     */
    public function savedListsForUser(User $user): Collection;

    /**
     * Get the user's lists annotated with whether they contain the post.
     *
     * @return Collection<int, BookmarkList>
     */
    public function listsWithPostState(User $user, int $postId): Collection;

    /**
     * Paginate the published posts stored in a list.
     */
    public function paginateListPosts(BookmarkList $list, int $perPage): LengthAwarePaginator;

    /**
     * Paginate the lists shown on a user's profile tab together with their preview images.
     *
     * @return LengthAwarePaginator<int, BookmarkList>
     */
    public function profileListsForUser(User $user, bool $includePrivate, ProfileListsDTO $dto): LengthAwarePaginator;

    /**
     * Resolve a public list owned by the given user.
     */
    public function publicListForUser(User $user, string $slug): ?BookmarkList;

    /**
     * Determine whether the user has saved the list.
     */
    public function isSavedByUser(User $user, BookmarkList $list): bool;
}
