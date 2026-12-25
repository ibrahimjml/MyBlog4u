<?php

namespace App\Repositories\Caches;

use App\DTOs\User\FollowingListDTO;
use App\DTOs\User\ProfileHomeDTO;
use App\DTOs\User\UserActivityDTO;
use App\Repositories\Interfaces\UserInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\User;

class UserCacheDecorator implements UserInterface
{
    public function __construct(private UserInterface $repo){}

    public function getBySearch($dto, int $limit): Collection
    {
        $key = sprintf('users:search:%s:%d', md5(strtolower(trim($dto->search))), $limit);
        return Cache::tags(['users_results'])->remember($key, now()->addMinutes(10),fn () => $this->repo->getBySearch($dto, $limit));
    }

    public function getPaginatedArticles(User $user, ProfileHomeDTO $dto): LengthAwarePaginator
    {
        $key = sprintf('profile_home_posts:user:%d:sort:%s:page:%d:perpage:%d', $user->id, $dto->sort->value, $dto->page, $dto->perPage);
        return Cache::tags(['users_profile_posts', "profile_home:{$user->id}"])->remember($key, now()->addDay(),fn () => $this->repo->getPaginatedArticles($user, $dto));
    }

      public function getUserActivities(User $user, UserActivityDTO $dto): LengthAwarePaginator
    {
        $key = sprintf(
            'user_activities:user:%d:%s',
            $user->id,
            $dto->cacheKey()
        );

        return Cache::tags(['user_activities', "user_activities:{$user->id}"])
            ->remember($key, now()->endOfDay(), fn () =>
                $this->repo->getUserActivities($user, $dto)
            );
    }

    public function getPaginatedConnections(User $user, FollowingListDTO $dto): LengthAwarePaginator
    {
        $key = sprintf(
            'user_connections:user:%d:tab:%s:search:%s:page:%d:perpage:%d',
            $user->id,
            $dto->tab->value,
            md5(strtolower((string) $dto->search)),
            $dto->page,
            $dto->perPage
        );

        return Cache::tags(['user_connections', "user_connections:{$user->id}"])
            ->remember($key, now()->addMinutes(5), fn () => $this->repo->getPaginatedConnections($user, $dto));
    }

    public function getFollowingsForMention(User $user, string $query, int $limit = 8): Collection
    {
        $key = sprintf(
            'users:mention:%d:%s:%d',
            $user->id,
            md5(strtolower(trim($query))),
            $limit
        );

        return Cache::tags(['users_results', "user_connections:{$user->id}"])
            ->remember($key, now()->endOfDay(), fn () => $this->repo->getFollowingsForMention($user, $query, $limit));
    }
}