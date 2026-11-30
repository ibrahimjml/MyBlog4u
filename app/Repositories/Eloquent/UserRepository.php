<?php

namespace App\Repositories\Eloquent;

use App\DTOs\User\FollowingListDTO;
use App\DTOs\User\ProfileHomeDTO;
use App\DTOs\User\UserActivityDTO;
use App\Queries\UserActivityQuery;
use App\Models\User;
use App\Repositories\Interfaces\UserInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Fluent;

class UserRepository implements UserInterface
{
   public function __construct(private readonly UserActivityQuery $activityQuery) {}

   public function getBySearch( $dto, int $limit): Collection 
    {
        return User::query()
            ->activated()
            ->where('is_blocked',false)
            ->search($dto->search)
            ->limit($limit)
            ->get();
            
    }

    public function getPaginatedArticles(User $user, ProfileHomeDTO $dto): LengthAwarePaginator
    {
        return $user->posts()
               ->published()
               ->with([
                   'user:id,name,username,avatar',
                   'hashtags:id,name',
               ])
               ->withCount('totalcomments')
               ->orderByDesc('is_pinned')
               ->orderByRaw('CASE WHEN is_pinned = 1 THEN pinned_at END DESC')
               ->articlesSort($dto->sort)
               ->paginate($dto->perPage, ['*'], 'home_page', $dto->page)
               ->appends($dto->query());
    }

    public function getUserActivities(User $user, UserActivityDTO $dto): LengthAwarePaginator
    {
        $activities = collect()
            ->concat($this->activityQuery->getActivityPosts($user, $dto))
            ->concat($this->activityQuery->getActivityComments($user, $dto))
            ->concat($this->activityQuery->getActivityMentions($user, $dto))
            ->concat($this->activityQuery->getActivityLikes($user, $dto))
            ->concat($this->activityQuery->getActivityFollows($user, $dto));

        $sorted = $activities
            ->sortByDesc(fn (array $activity) => $activity['date']->getTimestamp())
            ->values();

        $total  = $sorted->count();
        $offset = max(0, ($dto->page - 1) * $dto->perPage);
        $items  = $sorted->slice($offset, $dto->perPage)->values();

        $grouped = $items->groupBy(
            fn (array $activity) => $activity['date']->format('M j Y')
        );

        return new Paginator(
            $grouped,
            $total,
            $dto->perPage,
            $dto->page,
            [
                'path'     => request()->url(),
                'query'    => $dto->query(),
                'pageName' => 'activity_page',
            ]
        );
    }

    public function getAllPosts(User $user, Fluent $sort, int $perPage, int $page): LengthAwarePaginator
    {
        return $user->posts()
             ->withCount(['likes', 'comments'])
             ->with(['hashtags','categories'])
             ->DashboardFilter($sort)
             ->paginate($perPage,['*'],'my_posts',$page)
             ->withQueryString();
    }

    public function getPaginatedConnections(User $user, FollowingListDTO $dto): LengthAwarePaginator
    {
        return $user->{$dto->tab->relation()}()
            ->notBlocked()
            ->when(filled($dto->search), fn ($query) => $query->search($dto->search))
            ->withCardCounts()
            ->latest('followers.created_at')
            ->paginate($dto->perPage, ['*'], 'page', $dto->page)
            ->appends($dto->query());
    }
}