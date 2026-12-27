<?php

namespace App\Observers;

use App\Actions\Blog\PurgePostAction;
use App\Events\ActiveSessionActivityEvent;
use App\Helpers\CleanupNotifications;
use App\Models\BookmarkList;
use App\Models\Comment;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Profile;
use App\Models\Report;
use App\Models\User;
use App\Services\ClearCacheService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserObserver
{
    /**
     * Handle the User "deleting" event.
     */
    public function created(User $user)
    {
        if (app()->runningInConsole()) {
            return;
        }
        $user->profile()->create([
            'is_public' => true,
            'user_id' => $user->id,
        ]);
        // clear cache
        app(ClearCacheService::class)->clearUserCaches();
    }

    public function updated(User $user)
    {
        // clear cache
        app(ClearCacheService::class)->clearUserCaches();

        if ($user->wasChanged('is_blocked')) {
            app(ClearCacheService::class)->clearPublicContentCaches();
        }

        ActiveSessionActivityEvent::dispatchForCurrentUser();
    }

    public function deleting(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user->posts()->get()->each(fn ($post) => app(PurgePostAction::class)->execute($post));

            $profileId = $user->profile()->value('id');
            if ($profileId) {
                Report::where('reportable_type', Profile::TABLE)
                    ->where('reportable_id', $profileId)
                    ->get()
                    ->each
                    ->delete();
            }

            $commentIds = $user->comments()->pluck('id');
            if ($commentIds->isNotEmpty()) {
                Report::where('reportable_type', Comment::TABLE)
                    ->whereIn('reportable_id', $commentIds)
                    ->get()
                    ->each
                    ->delete();
            }

            $listIds = $user->bookmarkLists()->pluck('list_id');
            if ($listIds->isNotEmpty()) {
                Report::where('reportable_type', BookmarkList::TABLE)
                    ->whereIn('reportable_id', $listIds)
                    ->get()
                    ->each
                    ->delete();
            }

            Report::where('reporter_id', $user->id)->get()->each->delete();

            $user->notifications()->delete();
            CleanupNotifications::deleteRelatedNotifications($user);

            if ($user->avatar !== 'default.jpg' && Storage::disk('public')->exists("avatars/{$user->avatar}")) {
                Storage::disk('public')->delete("avatars/{$user->avatar}");
            }

            if ($user->cover_photo !== 'sunset.jpg' && Storage::disk('public')->exists("covers/{$user->cover_photo}")) {
                Storage::disk('public')->delete("covers/{$user->cover_photo}");
            }

            $likedPostIds = $user->likes()->pluck('post_id');
            Post::whereIn('id', $likedPostIds)->decrement('likes_count');

            $postviewids = PostView::where('viewer_id', $user->id)->pluck('post_id');
            Post::whereIn('id', $postviewids)->decrement('views');

            $user->likes()->delete();
            $user->comments()->delete();
            $user->replies()->delete();
            $user->followers()->detach();
            $user->followings()->detach();

        });
    }

    public function deleted(User $user): void
    {
        // clear cache
        app(ClearCacheService::class)->clearUserCaches();
    }
}
