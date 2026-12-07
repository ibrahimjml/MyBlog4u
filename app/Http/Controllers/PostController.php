<?php

namespace App\Http\Controllers;

use App\Actions\Blog\CreatePostAction;
use App\Actions\Blog\CreatePostViewAction;
use App\Actions\Blog\DeletePostAction;
use App\Actions\Blog\RestorePostAction;
use App\Actions\Blog\TogglePostStatusAction;
use App\Actions\Blog\UpdatePostAction;
use App\DTOs\BlogFilterDTO;
use App\DTOs\CreatePostDTO;
use App\DTOs\UpdatePostDTO;
use App\Enums\Blog\BlogTab;
use App\Enums\ReportReason;
use App\Http\Requests\App\CreatePostRequest;
use App\Http\Requests\App\FilterRequest;
use App\Http\Requests\App\UpdatePostRequest;
use App\Http\Resources\UserCardResource;
use App\Models\AdPlacement;
use App\Models\Category;
use App\Models\Hashtag;
use App\Models\Post;
use App\Repositories\Interfaces\NewsInterface;
use App\Repositories\Interfaces\PostInterface;
use App\Services\ImageGenerator\ImageGenerator;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function __construct(
        private PostInterface $repo,
        private NewsInterface $news,
        private SearchService $searchService,
        private CreatePostAction $createPostAction,
        private UpdatePostAction $updatePostAction,
        private DeletePostAction $deletePostAction,
        private TogglePostStatusAction $togglePostStatusAction,
    ) {
        $this->middleware(['auth', 'verified'])->except(['blogpost', 'viewPost', 'search', 'generateCover']);
    }

    public function blogpost(FilterRequest $request)
    {
        $dto = BlogFilterDTO::fromRequest($request);
        guest_not_allowed_filter_following($dto);

        $postList = $this->repo->getPaginatedPosts($dto);
        attach_author_cards($postList);

        $tags = $this->repo->getPopularTags();
        $cats = $this->repo->getCategories();
        $whoToFollow = auth()->check()
                    ? $this->repo->getWhoToFollow(auth()->id())
                    : collect();
        $userCards = UserCardResource::collection($whoToFollow->keyBy('username'))->resolve();
        $latestNews = $this->news->getLatestSources();
        $inner_ads = AdPlacement::active()
            ->where('ad_position', \App\Enums\Adplacements\AdPosition::INNER_FEED)
            ->get();
        $trendingTags = $this->repo->getTrendingTagsAllTime(null, 6);
        $trendingTag = $dto->tab === BlogTab::TRENDING_TAG
                         ? $this->repo->getMostTrendingTagFor($dto->resolvedSort()->periodStart())
                         : null;

        if ($request->ajax()) {
            $html = view('blog.partials.posts-ajax', [
                'posts' => $postList,
                'ads' => $inner_ads,
                'filter' => $dto,
                'trendingTags' => $trendingTags,
                'trendingTag' => $trendingTag,
            ])->render();

            $extra = $request->boolean('refresh_filter')
              ? [
                  'filterHtml' => view('components.blog-filter', ['filter' => $dto])->render(),
                  'trendingTagHtml' => view('blog.partials.trending-tag-header', [
                      'filter' => $dto,
                      'trendingTag' => $trendingTag,
                  ])->render(),
                  'url' => $dto->canonicalUrl($request->url()),
              ]
              : [];

            return infinite_scroll_response($html, $postList, $extra);
        }

        return view('blog.blog', [
            'tags' => $tags,
            'categories' => $cats,
            'users' => $whoToFollow,
            'userCards' => $userCards,
            'posts' => $postList,
            'news' => $latestNews,
            'filter' => $dto,
            'ads' => $inner_ads,
            'trendingTag' => $trendingTag,
            'trendingTags' => $trendingTags,
        ]);
    }

    public function generateCover($type, Post $post, ImageGenerator $generator)
    {
        $image = match ($type) {
            'cover' => $generator->forHandlePostUpload($post->title),
            'og' => $generator->forHandleOgImage($post),
            default => abort(404),
        };

        return response($image)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=31536000');
    }

    public function viewPost(Post $post, CreatePostViewAction $createPostViewAction)
    {
        Gate::authorize('view', $post);

        $post->loadMissing([
            'user.roles:id,name',
            'viewers:id,name,username,avatar',
            'categories:id,name',
            'hashtags:id,name',
        ]);

        $page = (int) request('page', 1);
        $perpage = (int) request('perpage', 5);

        $post->morearticles = $this->repo->getRelatedArticles($post);
        $post->latestblogs = $this->repo->getLatestBlogs($post);
        $post->viewwholiked = $this->repo->getPostLikes($post);
        $post->comments = $this->repo->getPaginatedComments($post, $page, $perpage);
        attach_author_cards($post->comments);
        $post->reasons = $this->getReportReasons();

        $post->loadCount('totalcomments');

        // generate post view
        $createPostViewAction->handle($post);
        // ads
        $ads = AdPlacement::active()->get();

        return view('post', [
            'post' => $post,
            'comments' => $post->comments,
            'latestblogs' => $post->latestblogs,
            'morearticles' => $post->morearticles,
            'viewwholiked' => $post->viewwholiked,
            'reasons' => $post->reasons,
            'ads' => $ads,
        ]);
    }

    public function createpage()
    {
        $this->authorize('create', Post::class);

        $allhashtags = Hashtag::active()->pluck('name');
        $categories = Category::select('id', 'name')->get();

        return view('create', [
            'allhashtags' => $allhashtags,
            'categories' => $categories,
        ]);
    }

    public function search(Request $request)
    {
        return $this->searchService->getSearch($request);
    }

    public function create(CreatePostRequest $request)
    {
        $this->authorize('create', Post::class);

        $dto = CreatePostDTO::fromAppRequest($request);
        $post = $this->createPostAction->execute($dto);

        if ($request->expectsJson()) {
            if (! $post) {
                return response()->json([
                    'message' => 'Unable to create the post. Please try again.',
                ], 422);
            }

            return response()->json([
                'message' => 'Post created successfully.',
                'redirect' => route('dashboard.posts'),
            ]);
        }

        toastr()->success('posted successfuly', ['timeOut' => 1000]);

        return redirect()->route('dashboard.posts');
    }

    public function delete($slug)
    {
        $post = Post::whereSlug($slug)->firstOrFail();
        $this->authorize('delete', $post);

        $trashed = $this->deletePostAction->execute($post);

        if (! $trashed) {
            toastr()->error('Failed to delete post, please try again', ['timeOut' => 1000]);

            return redirect()->route('dashboard.posts');
        }

        session()->put('undo_post', [
            'slug' => $trashed->slug,
            'title' => $trashed->title,
            'seconds' => Post::RESCUE_FOR_SECONDS,
            'expires_at' => now()->addSeconds(Post::RESCUE_FOR_SECONDS)->timestamp,
        ]);

        toastr()->success('Post deleted. You can undo this for '.Post::RESCUE_FOR_SECONDS.' seconds.', ['timeOut' => 2000]);

        return redirect()->route('dashboard.posts');
    }

    public function restore($slug, RestorePostAction $restorePostAction)
    {
        $post = Post::whereSlug($slug)->firstOrFail();
        $this->authorize('restore', $post);

        $undo = session('undo_post');
        $expired = ! $undo
            || ($undo['slug'] ?? null) !== $slug
            || now()->timestamp >= ($undo['expires_at'] ?? 0);

        if ($expired) {
            session()->forget('undo_post');

            if (request()->expectsJson()) {
                return response()->json(['message' => 'Restore window expired.'], 410);
            }

            toastr()->error('The undo window has expired.', ['timeOut' => 2000]);

            return redirect()->route('dashboard.posts');
        }

        $restored = $restorePostAction->execute($post);
        session()->forget('undo_post');

        if (request()->expectsJson()) {
            return response()->json(['restored' => $restored], $restored ? 200 : 422);
        }

        if (! $restored) {
            toastr()->error('This post can no longer be restored.', ['timeOut' => 2000]);

            return redirect()->route('dashboard.posts');
        }

        toastr()->success('Post restored successfully', ['timeOut' => 1500]);

        return redirect()->route('dashboard.posts');
    }

    public function toggleStatus($slug)
    {
        $post = Post::whereSlug($slug)->firstOrFail();
        $this->authorize('update', $post);

        $updated = $this->togglePostStatusAction->execute($post);

        if (! $updated) {
            toastr()->error('This post status cannot be changed.', ['timeOut' => 1500]);

            return redirect()->route('dashboard.posts');
        }

        toastr()->success('Post status updated to '.$updated->status->label(), ['timeOut' => 1500]);

        return redirect()->route('dashboard.posts');
    }

    public function editpost($slug)
    {
        $post = Post::whereSlug($slug)->firstOrFail();
        $this->authorize('view', $post);

        $hashtags = $post->hashtags()->pluck('name')->implode(', ');
        $allhashtags = Hashtag::active()->pluck('name');
        $categories = Category::select('id', 'name')->get();

        return view('updatepost', [
            'post' => $post,
            'hashtags' => $hashtags,
            'allhashtags' => $allhashtags,
            'categories' => $categories,
        ]);
    }

    public function update($slug, UpdatePostRequest $request)
    {
        $post = Post::whereSlug($slug)->firstOrFail();
        $this->authorize('update', $post);

        $dto = UpdatePostDTO::fromAppRequest($request, $post);
        $updated = $this->updatePostAction->execute($post, $dto);

        if ($request->expectsJson()) {
            if (! $updated) {
                return response()->json([
                    'message' => 'Unable to update the post. Please try again.',
                ], 422);
            }

            return response()->json([
                'message' => 'Post updated successfully.',
                'redirect' => route('dashboard.posts'),
            ]);
        }

        toastr()->success('Post updated successfully', ['timeOut' => 1000]);

        return redirect()->route('dashboard.posts');
    }

    private function getReportReasons()
    {
        return collect(ReportReason::postReasons())->map(function ($case) {
            return [
                'name' => $case->name,
                'value' => $case->value,
            ];
        });
    }
}
