<?php

namespace App\Services\Admin;

use App\Enums\PostStatus;
use App\Events\PostCreatedEvent;
use App\Models\Post;
use Carbon\CarbonInterface;
use Illuminate\Support\Fluent;

class PostsService
{
    public function getStats(): array
    {
        return [
            [
                'label' => 'Total Pending',
                'value' => Post::query()->where('status', PostStatus::PENDING->value)->count(),
                'icon'  => 'fas fa-clock',
                'color' => 'bg-amber-500',
                'url'   => route('admin.posts.page', ['sort' => PostStatus::PENDING->value]),
            ],
            [
                'label' => 'Total Approved',
                'value' => Post::query()->where('status', PostStatus::PUBLISHED->value)->count(),
                'icon'  => 'fas fa-check-circle',
                'color' => 'bg-green-600',
                'url'   => route('admin.posts.page', ['sort' => PostStatus::PUBLISHED->value]),
            ],
            [
                'label' => 'Total Trashed',
                'value' => Post::query()->whereNotNull('trashed_at')->count(),
                'icon'  => 'fas fa-trash-restore',
                'color' => 'bg-slate-500',
            ],
            [
                'label' => 'Total Banned',
                'value' => Post::query()->where('status', PostStatus::BANNED->value)->count(),
                'icon'  => 'fas fa-ban',
                'color' => 'bg-red-600',
                'url'   => route('admin.posts.page', ['sort' => PostStatus::BANNED->value]),
            ],
            [
                'label' => 'Total Scheduled',
                'value' => Post::query()->where('status', PostStatus::SCHEDULED->value)->count(),
                'icon'  => 'fas fa-calendar-alt',
                'color' => 'bg-violet-600',
                'url'   => route('admin.posts.page', ['sort' => PostStatus::SCHEDULED->value]),
            ],
        ];
    }

    public function getPosts(Fluent $filters)
    {
        return Post::query()
            ->with(['user', 'allHashtags', 'categories'])
            ->adminFilter($filters)
            ->withCount('totalcomments')
            ->paginate(7, ['*'], 'admin_posts')
            ->withQuerystring();
    }
    public function updateStatus(Post $post, PostStatus $status, ?CarbonInterface $scheduledAt = null)
    {
        $wasPublished = $post->status === PostStatus::PUBLISHED;

        $post->published_at = null;
        $post->scheduled_at = null;
        $post->banned_at = null;
        $post->trashed_at = null;

        match ($status) {
            PostStatus::PUBLISHED => $post->published_at = now(),
            PostStatus::BANNED    => $post->banned_at = now(),
            PostStatus::SCHEDULED => $post->scheduled_at = $scheduledAt,
            default               => null,
        };

        $post->status = $status;
        $post->save();

        if (! $wasPublished && $status === PostStatus::PUBLISHED) {
            event(new PostCreatedEvent($post));
        }
    }

}
