<?php

namespace App\Queries;

use App\Models\BookmarkList;
use App\Models\Post;
use Illuminate\Support\Collection;

class ProfileListQuery
{
	/**
     * Attach up to three cover images to each list.
     *
     * @param  Collection<int, BookmarkList>  $lists
     */
    public static function attachPreviewImages(Collection $lists): void
    {
        if ($lists->isEmpty()) {
            return;
        }

        $images = Post::query()
            ->select([
                'posts.id',
                'posts.slug',
                'posts.image_path',
                'posts.updated_at',
                'bookmarklist_post.list_id',
            ])
            ->join('bookmarklist_post', 'bookmarklist_post.post_id', '=', 'posts.id')
            ->whereIn('bookmarklist_post.list_id', $lists->modelKeys())
            ->published()
            ->orderByDesc('bookmarklist_post.created_at')
            ->get()
            ->groupBy('list_id')
            ->map(fn (Collection $posts) => $posts->take(3)->pluck('image_url')->all());

        $lists->each(function (BookmarkList $list) use ($images) {
            $list->setAttribute('preview_images', $images->get($list->list_id, []));
        });
    }
}