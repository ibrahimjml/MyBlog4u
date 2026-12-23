<?php

namespace App\Repositories\Eloquent;

use App\DTOs\Dashboard\PostsOverviewDTO;
use App\Enums\Dashboard\StatsPeriod;
use App\Enums\FollowerStatus;
use App\Enums\PostStatus;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\PostView;
use App\Models\ProfileView;
use App\Models\User;
use App\Repositories\Interfaces\DashboardInterface;
use App\Services\Dashboard\StatsSeriesService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DashboardRepository implements DashboardInterface
{
    public function __construct(
        private StatsSeriesService $series,
    ) {}

    public function getPostsOverview(User $user, PostsOverviewDTO $dto): LengthAwarePaginator
    {
        return $user->posts()
            ->select([
                'posts.id',
                'posts.title',
                'posts.slug',
                'posts.views',
                'posts.status',
                'posts.created_at',
                'posts.published_at',
                'posts.scheduled_at',
                'posts.banned_at'
            ])
            ->withCount(['totalcomments','likes'])
            ->postsOverview($dto)
            ->paginate($dto->perPage, ['*'], 'page', $dto->page)
            ->appends($dto->query());
    }

    public function getOverviewTotals(User $user): array
    {
        $totals = Post::query()
            ->where('user_id', $user->id)
            ->notTrashed()
            ->selectRaw('COALESCE(SUM(likes_count), 0) as total_likes')
            ->selectRaw('COALESCE(SUM(views), 0) as total_post_views')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as total_published_posts', [PostStatus::PUBLISHED->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as total_pending_posts', [PostStatus::PENDING->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as total_draft_posts', [PostStatus::DRAFT->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as total_scheduled_posts', [PostStatus::SCHEDULED->value])
            ->first();

        $totalComments = Comment::query()
            ->whereIn('post_id', $this->postIdsQuery($user))
            ->count();

        return [
            'total_likes' => (int) ($totals->total_likes ?? 0),
            'total_post_views' => (int) ($totals->total_post_views ?? 0),
            'total_post_comments' => $totalComments,
            'total_published_posts' => (int) ($totals->total_published_posts ?? 0),
            'total_pending_posts' => (int) ($totals->total_pending_posts ?? 0),
            'total_draft_posts' => (int) ($totals->total_draft_posts ?? 0),
            'total_scheduled_posts' => (int) ($totals->total_scheduled_posts ?? 0),
        ];
    }

    public function getUserStats(User $user, StatsPeriod $period): array
    {
        $anchor = $user->created_at ?? now();
        $postIds = fn () => $this->postIdsQuery($user);

        $profileViews = fn () => ProfileView::query()->where('profile_id', $user->id);
        $likes = fn () => Like::query()->whereIn('post_id', $postIds());
        $comments = fn () => Comment::query()->whereIn('post_id', $postIds());
        $bookmarks = fn () => DB::table('bookmarklist_post')->whereIn('post_id', $postIds());
        $followers = fn () => DB::table('followers')
            ->join('users', 'users.id', '=', 'followers.follower_id')
            ->where('followers.user_id', $user->id)
            ->where('followers.status', FollowerStatus::ACCEPTED->value)
            ->where('users.is_blocked', false);

        $profileViewsSeries = $this->series->series($profileViews(), 'created_at', $period, $anchor);
        $likesSeries = $this->series->series($likes(), 'created_at', $period, $anchor);
        $commentsSeries = $this->series->series($comments(), 'created_at', $period, $anchor);
        $followersSeries = $this->series->series($followers(), 'followers.created_at', $period, $anchor);

        return [
            'summary' => [
                'profile_views' => $this->series->count($profileViews(), 'created_at', $period, $anchor),
                'likes' => $this->series->count($likes(), 'created_at', $period, $anchor),
                'comments' => $this->series->count($comments(), 'created_at', $period, $anchor),
                'bookmarks' => $this->series->count($bookmarks(), 'created_at', $period, $anchor),
                'followers' => $this->series->count($followers(), 'followers.created_at', $period, $anchor),
            ],
            'charts' => [
                'profile_views' => $this->chartPayload('Profile views', $profileViewsSeries),
                'reactions' => $this->chartPayload('Post likes', $likesSeries),
                'comments' => $this->chartPayload('Comments', $commentsSeries),
                'followers' => $this->chartPayload('New followers', $followersSeries),
            ],
        ];
    }

    public function getPostStats(Post $post, StatsPeriod $period): array
    {
        $anchor = $post->created_at ?? now();

        $views = fn () => PostView::query()->where('post_id', $post->id);
        $likes = fn () => Like::query()->where('post_id', $post->id);
        $comments = fn () => Comment::query()->where('post_id', $post->id);

        $viewsSeries = $this->series->series($views(), 'created_at', $period, $anchor);
        $likesSeries = $this->series->series($likes(), 'created_at', $period, $anchor);
        $commentsSeries = $this->series->series($comments(), 'created_at', $period, $anchor);

        $viewsCount = $period === StatsPeriod::ALL
            ? (int) $post->views
            : $this->series->count($views(), 'created_at', $period, $anchor);

        return [
            'summary' => [
                'views' => $viewsCount,
                'likes' => $this->series->count($likes(), 'created_at', $period, $anchor),
                'comments' => $this->series->count($comments(), 'created_at', $period, $anchor),
            ],
            'charts' => [
                'views' => $this->chartPayload('Post views', $viewsSeries),
                'likes' => $this->chartPayload('Post likes', $likesSeries),
                'comments' => $this->chartPayload('Post comments', $commentsSeries),
            ],
        ];
    }

    private function postIdsQuery(User $user)
    {
        return Post::query()
            ->where('user_id', $user->id)
            ->notTrashed()
            ->select('id');
    }

    /**
     * @param  array{labels: array<int, string>, values: array<int, int>}  $series
     * @return array<string, mixed>
     */
    private function chartPayload(string $name, array $series): array
    {
        return [
            'labels' => $series['labels'],
            'series' => [
                [
                    'name' => $name,
                    'data' => $series['values'],
                ],
            ],
        ];
    }
}
