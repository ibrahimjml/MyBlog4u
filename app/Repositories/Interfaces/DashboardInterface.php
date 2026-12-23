<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Dashboard\PostsOverviewDTO;
use App\Enums\Dashboard\StatsPeriod;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DashboardInterface
{
    public function getPostsOverview(User $user, PostsOverviewDTO $dto): LengthAwarePaginator;

    /**
     * @return array{total_likes: int, total_post_views: int, total_post_comments: int, total_published_posts: int, total_pending_posts: int, total_draft_posts: int, total_scheduled_posts: int}
     */
    public function getOverviewTotals(User $user): array;

    /**
     * @return array{summary: array<string, int>, charts: array<string, array<string, mixed>>}
     */
    public function getUserStats(User $user, StatsPeriod $period): array;

    /**
     * @return array{summary: array<string, int>, charts: array<string, array<string, mixed>>}
     */
    public function getPostStats(Post $post, StatsPeriod $period): array;
}
