<?php
namespace App\Repositories\Interfaces;

use App\DTOs\BlogFilterDTO;
use App\DTOs\PostFilterDTO;
use App\Models\Hashtag;
use App\Models\Post;
use DateTimeInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PostInterface
{
    /**
     * Get the paginated blog feed for the given filter.
     *
     * @param  int  $perPage
     * @param  \App\DTOs\BlogFilterDTO  $filter
     * @param  int  $page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPaginatedPosts(int $perPage, BlogFilterDTO $filter, int $page):  LengthAwarePaginator;

    /**
     * Search published posts.
     *
     * @param  \App\DTOs\PostFilterDTO  $dto
     * @param  int  $limit
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>
     */
    public function getBySearch(PostFilterDTO $dto, int $limit): Collection;

    /**
     * Get the most popular tags.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Hashtag>
     */
    public function getPopularTags() : Collection;

    /**
     * Get categories that have posts.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category>
     */
    public function getCategories() :Collection;

    /**
     * Get suggested users to follow for a viewer.
     *
     * @param  int  $userId
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\User>
     */
    public function getWhoToFollow(int $userId) : Collection;

    /**
     * Get saved posts for bookmarks.
     *
     * @param  array<int, int>  $ids
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getSavedPosts(array $ids, int $perPage): LengthAwarePaginator;

    /**
     * Get related articles by the same author.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>
     */
    public function getRelatedArticles(Post $post);

    /**
     * Get the latest articles excluding the given post.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>
     */
    public function getLatestBlogs(Post $post);

    /**
     * Get the latest posts for the home feed.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>
     */
    public function getLatestForHomeFeed();

    /**
     * Get the users who liked a post.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Like>
     */
    public function getPostLikes(Post $post);

    /**
     * Get featured posts.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>
     */
    public function getFeaturedPosts();

    /**
     * Get the most trending tag with its posts and author avatars.
     *
     * @param  int|null  $postsLimit
     * @return array{tag: \App\Models\Hashtag|null, posts: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post>, avatars: array<int, mixed>}
     */
    public function getMostTrendingTag(?int $postsLimit = 3): array;

    /**
     * Get the most trending tag for a period.
     *
     * @param  \DateTimeInterface|null  $from
     * @return \App\Models\Hashtag|null
     */
    public function getMostTrendingTagFor(?DateTimeInterface $from = null): ?Hashtag;

    /**
     * Get trending tags of all time.
     *
     * @param  array<int, int>|null  $excludeTagIds
     * @param  int  $limit
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Hashtag>
     */
    public function getTrendingTagsAllTime(?array $excludeTagIds, int $limit): Collection;

    /**
     * Get paginated comments for a post with their nested replies.
     *
     * @param  \App\Models\Post  $post
     * @param  int  $page
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPaginatedComments(Post $post, int $page , int $perPage ): LengthAwarePaginator;
}
