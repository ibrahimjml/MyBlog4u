<?php

namespace App\Services\Admin;

use App\Enums\PostStatus;
use App\Events\PostCreatedEvent;
use App\Models\Post;
use Carbon\CarbonInterface;
use Illuminate\Support\Fluent;

class PostsService
{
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
