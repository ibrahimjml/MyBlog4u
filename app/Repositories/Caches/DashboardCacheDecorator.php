<?php

namespace App\Repositories\Caches;

use App\DTOs\Dashboard\PostsOverviewDTO;
use App\Enums\Dashboard\StatsPeriod;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Interfaces\DashboardInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class DashboardCacheDecorator implements DashboardInterface
{
    public function __construct(private DashboardInterface $repo) {}

    public function getPostsOverview(User $user, PostsOverviewDTO $dto): LengthAwarePaginator
    {
        $key = "user:{$user->id}:{$dto->cacheKey()}";

        return Cache::tags(['user_posts', "user_posts:{$user->id}"])
            ->remember($key, 900, fn () => $this->repo->getPostsOverview($user, $dto));
    }

    public function getOverviewTotals(User $user): array
    {
        return $this->repo->getOverviewTotals($user);
    }

    public function getUserStats(User $user, StatsPeriod $period): array
    {
        return $this->repo->getUserStats($user, $period);
    }

    public function getPostStats(Post $post, StatsPeriod $period): array
    {
        return $this->repo->getPostStats($post, $period);
    }
}
