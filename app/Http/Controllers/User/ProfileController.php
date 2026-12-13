<?php

namespace App\Http\Controllers\User;

use App\Actions\CreateProfileViewAction;
use App\DTOs\User\ProfileHomeDTO;
use App\DTOs\User\ProfileListsDTO;
use App\DTOs\User\UserActivityDTO;
use App\Enums\ProfileArticleSort;
use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckIfBlocked;
use App\Http\Requests\App\ProfileHomeRequest;
use App\Http\Requests\App\ProfileListsRequest;
use App\Http\Requests\App\ShowListRequest;
use App\Http\Requests\App\UserActivityRequest;
use App\Models\ProfileView;
use App\Models\User;
use App\Repositories\Interfaces\BookmarkListInterface;
use App\Repositories\Interfaces\UserInterface;

class ProfileController extends Controller
{
    public function __construct(
        protected CreateProfileViewAction $view,
        protected UserInterface $repo,
        protected BookmarkListInterface $lists,
    ) {
        $this->middleware(CheckIfBlocked::class);
    }

    public function Home(ProfileHomeRequest $request, User $user)
    {
        abort_if_user_not_activated($user);
        abort_if_user_blocked($user);

        if (! $request->ajax() && ! $request->expectsJson() && $request->query('sort') === ProfileArticleSort::RECENT->value) {
            return redirect()->route('profile.home', array_merge(
                $request->except('sort'),
                ['user' => $user->username]
            ));
        }

        if (auth()->check()) {
            $viewer = auth()->user();
            $this->view->execute($user, $viewer);
        }

        $dto = ProfileHomeDTO::fromRequest($request);
        $articles = $this->repo->getPaginatedArticles($user, $dto);

        if ($request->ajax() || $request->expectsJson()) {
            $html = view('profile.partials.home-ajax', [
                'articles' => $articles,
            ])->render();

            return infinite_scroll_response($html, $articles);
        }

        $articleItems = $articles->getCollection();

        $pinned = $articleItems->where('is_pinned', true)->values();
        $feed = $articleItems->reject(fn ($post) => $post->is_pinned)->values();

        $articles->setCollection($feed);

        $feedCount = max(0, $articles->total() - $user->posts()->published()->where('is_pinned', true)->count());

        $tags = $feed->flatMap(fn ($post) => $post->hashtags->pluck('name'))
            ->unique()
            ->take(5);

        $pinnedTag = $pinned->mapWithKeys(fn ($post) => [
            $post->id => $post->hashtags->first()?->name,
        ]);

        return view('profile.profile', array_merge([
            'articles' => $articles,
            'pinned' => $pinned,
            'pinnedTag' => $pinnedTag,
            'tags' => $tags,
            'feedCount' => $feedCount,
            'sort' => $dto->sort,
        ], $this->ProfileData($user, 'home')));
    }

    public function activity(UserActivityRequest $request, User $user)
    {

        abort_if_user_not_activated($user);
        abort_if_user_blocked($user);

        $dto = UserActivityDTO::fromRequest($request, auth()->user());
        $activities = $this->repo->getUserActivities($user, $dto);

        if ($request->ajax() || $request->expectsJson()) {
            $html = view('profile.partials.activity-ajax', ['activities' => $activities])->render();

            return infinite_scroll_response($html, $activities);
        }

        return view('profile.profile', array_merge([
            'activities' => $activities,
        ], $this->ProfileData($user, 'activity')));
    }

    public function aboutme(User $user)
    {
        abort_if_user_not_activated($user);
        abort_if_user_blocked($user);

        return view('profile.profile', $this->ProfileData($user, 'about'));
    }

    public function lists(ProfileListsRequest $request, User $user)
    {
        abort_if_user_not_activated($user);
        abort_if_user_blocked($user);

        $viewer = $request->user();
        $isOwner = $viewer !== null && $viewer->is($user);
        $dto = ProfileListsDTO::fromRequest($request);

        $lists = $this->lists->profileListsForUser($user, $isOwner, $dto);

        if ($request->ajax() || $request->expectsJson()) {
            $html = view('profile.partials.lists-ajax', [
                'lists' => $lists,
                'user' => $user,
                'isOwner' => $isOwner,
            ])->render();

            return infinite_scroll_response($html, $lists);
        }

        return view('profile.profile', array_merge([
            'lists' => $lists,
            'isOwner' => $isOwner,
        ], $this->ProfileData($user, 'lists')));
    }

    public function bookmarkList(ShowListRequest $request, User $user, string $listSlug)
    {
        abort_if_user_not_activated($user);
        abort_if_user_blocked($user);

        $viewer = $request->user();
        $list = $this->lists->publicListForUser($user, $listSlug);

        $this->authorize('view', $list);

        $isSaved = $this->lists->isSavedByUser($viewer, $list);

        return view('profile.bookmark-list', [
            'user' => $user,
            'list' => $list,
            'posts' => $this->lists->paginateListPosts($list, 10),
            'isSaved' => $isSaved,
        ]);
    }

    private function ProfileData(User $user, string $section)
    {
        $user->loadCount(['followers', 'followings']);

        return [
            'user' => $user,
            'section' => $section,
            'postcount' => $user->posts()->published()->count(),
            'likescount' => $user->posts()->withCount('likes')->get()->sum('likes_count'),
            'commentscount' => $user->posts()->withCount('comments')->get()->sum('comments_count'),
            'profileviews' => ProfileView::query()->where('profile_id', $user->id)->with('viewer')->get(),
            'userSocials' => $user->newQuery()->socials(),
        ];
    }
}
