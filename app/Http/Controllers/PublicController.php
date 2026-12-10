<?php

namespace App\Http\Controllers;

use App\Actions\AcceptFollowAction;
use App\Actions\BookmarkList\SavePostToDefaultListAction;
use App\Actions\DeleteFollowAcceptNotificationAction;
use App\Actions\FollowUserAction;
use App\Actions\RejectFollowRequestAction;
use App\Actions\UnFollowUserAction;
use App\Http\Middleware\CheckIfBlocked;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Interfaces\PostInterface;
use App\Services\ClearCacheService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function __construct(
        private PostInterface $repo,
        protected FollowUserAction $followUserAction,
        protected UnFollowUserAction $unFollowUserAction,
        protected AcceptFollowAction $acceptFollowAction,
        protected RejectFollowRequestAction $rejectFollowRequestAction,
        protected SavePostToDefaultListAction $saveToDefaultList,
    ) {
        $this->middleware(['auth', 'verified', CheckIfBlocked::class])
            ->except(['save', 'getsavedposts']);
    }

    public function toggleFollow(User $user)
    {
        $follower = auth()->user();
        if ($follower->is($user)) {
            return response()->json(['error' => 'You cannot follow yourself.'], 400);
        }

        if ($follower->allFollowings()->where('user_id', $user->id)->exists()) {
            $this->unFollowUserAction->execute($follower, $user);

            return response()->json([
                'status' => null,
            ]);
        }
        $status = $this->followUserAction->execute($follower, $user);

        return response()->json(['status' => $status]);
    }

    public function accept(User $follower)
    {
        $this->acceptFollowAction->execute(auth()->user(), $follower);
        toastr()->success('Follow request accepted');

        return back();
    }

    // reject follow request
    public function reject(User $follower)
    {
        $this->rejectFollowRequestAction->execute(auth()->user(), $follower);
        toastr()->success('Follow request rejected');

        return back();
    }

    // remove follower
    public function removeFollower(User $follower)
    {
        $auth = auth()->user();
        $auth->followers()->detach($follower->id);
        DeleteFollowAcceptNotificationAction::execute($auth, $follower);

        $cache = app(ClearCacheService::class);
        $cache->clearUserConnectionsCaches($auth);
        $cache->clearUserConnectionsCaches($follower);

        toastr()->success('Follower removed');

        return back();
    }

    // unfollowing a user
    public function unfollow(User $user)
    {
        $follower = auth()->user();
        $this->unFollowUserAction->execute($follower, $user);
        toastr()->success('Unfollowed successfully');

        return back();
    }

    public function like(Post $post)
    {

        if ($post->is_liked()) {
            $like = $post->likes()->where('user_id', auth()->user()->id)->first();
            if ($like) {
                $like->delete();
                $post->decrement('likes_count');
            }

            return response()->json(['liked' => false]);
        }
        $post->likes()->create(['user_id' => auth()->user()->id]);
        $post->increment('likes_count');

        return response()->json([
            'liked' => true,
            'likes_count' => $post->likes_count,
        ]);
    }

    public function save(Request $request)
    {
        $fields = $request->validate([
            'post_id' => 'required|int|exists:posts,id',
        ]);
        $postId = (int) $fields['post_id'];

        if (auth()->check()) {
            $this->saveToDefaultList->execute(auth()->user(), $postId);

            return response()->json(['status' => 'added']);
        }

        $savedposts = array_map('intval', session('saved-to', []));

        if (in_array($postId, $savedposts, true)) {
            $savedposts = array_values(array_diff($savedposts, [$postId]));
            session(['saved-to' => $savedposts]);

            return response()->json(['status' => 'removed']);
        }

        $savedposts[] = $postId;
        session(['saved-to' => array_values(array_unique($savedposts))]);

        return response()->json(['status' => 'added']);
    }

    public function getsavedposts()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.library');
        }

        $getposts = array_map('intval', session('saved-to', []));
        $perpage = 5;
        $posts = $this->repo->getSavedPosts($getposts, $perpage);
        attach_author_cards($posts);

        return view('getsavedposts', [
            'posts' => $posts,
        ]);
    }
}
