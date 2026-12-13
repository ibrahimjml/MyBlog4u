<?php

namespace App\Repositories\Caches;

use App\DTOs\User\ProfileListsDTO;
use App\Models\BookmarkList;
use App\Models\User;
use App\Repositories\Interfaces\BookmarkListInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class BookmarkListCacheDecorator implements BookmarkListInterface
{
    private const TTL_SECONDS = 900;

    public function __construct(private BookmarkListInterface $repo) {}

    public function libraryForUser(User $user): Collection
    {
        $key = "bookmark_lists:library:user:{$user->id}";

        return Cache::tags(['bookmark_lists', "bookmark_lists:user:{$user->id}"])
            ->remember($key, self::TTL_SECONDS, fn () => $this->repo->libraryForUser($user));
    }

    public function savedListsForUser(User $user): Collection
    {
        $key = "bookmark_lists:saved:user:{$user->id}";

        return Cache::tags(['bookmark_lists', "bookmark_lists:user:{$user->id}"])
            ->remember($key, self::TTL_SECONDS, fn () => $this->repo->savedListsForUser($user));
    }

    public function listsWithPostState(User $user, int $postId): Collection
    {
        $key = "bookmark_lists:post_state:user:{$user->id}:post:{$postId}";

        return Cache::tags(['bookmark_lists', "bookmark_lists:user:{$user->id}"])
            ->remember($key, self::TTL_SECONDS, fn () => $this->repo->listsWithPostState($user, $postId));
    }

    public function paginateListPosts(BookmarkList $list, int $perPage): LengthAwarePaginator
    {
        $page = (int) request()->query('page', 1);
        $path = md5(request()->path());
        $key = "bookmark_lists:posts:list:{$list->list_id}:path:{$path}:perpage:{$perPage}:page:{$page}";

        return Cache::tags(['bookmark_lists', "bookmark_lists:list:{$list->list_id}"])
            ->remember($key, self::TTL_SECONDS, fn () => $this->repo->paginateListPosts($list, $perPage));
    }

    public function profileListsForUser(User $user, bool $includePrivate, ProfileListsDTO $dto): LengthAwarePaginator
    {
        $visibility = $includePrivate ? 'all' : 'public';
        $key = "bookmark_lists:profile:user:{$user->id}:{$visibility}:perpage:{$dto->perPage}:page:{$dto->page}";

        return Cache::tags(['bookmark_lists', "bookmark_lists:user:{$user->id}"])
            ->remember($key, self::TTL_SECONDS, fn () => $this->repo->profileListsForUser($user, $includePrivate, $dto));
    }

    public function publicListForUser(User $user, string $slug): ?BookmarkList
    {
        $key = "bookmark_lists:public:user:{$user->id}:slug:{$slug}";

        return Cache::tags(['bookmark_lists', "bookmark_lists:user:{$user->id}"])
            ->remember($key, self::TTL_SECONDS, fn () => $this->repo->publicListForUser($user, $slug));
    }

    public function isSavedByUser(User $user, BookmarkList $list): bool
    {
        $key = "bookmark_lists:saved:list:{$list->list_id}:user:{$user->id}";

        return Cache::tags(['bookmark_lists', "bookmark_lists:list:{$list->list_id}"])
            ->remember($key, self::TTL_SECONDS, fn () => $this->repo->isSavedByUser($user, $list));
    }
}
