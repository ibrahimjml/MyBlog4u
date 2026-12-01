<?php

namespace App\Queries;

use App\DTOs\User\UserActivityDTO;
use App\Enums\UserActivityType;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class UserActivityQuery
{
    /**
     * Get the user's published article activity.
     *
     * @param  \App\Models\User  $user
     * @param  \App\DTOs\User\UserActivityDTO  $dto
     * @return \Illuminate\Support\Collection<int, array{type: \App\Enums\UserActivityType, title: string, url: string, image_url: string|null, date: \Carbon\Carbon}>
     */
    public function getActivityPosts(User $user, UserActivityDTO $dto): Collection
    {
        if (! $dto->wants(UserActivityType::Posted)) {
            return collect();
        }

        return Post::query()
            ->published()
            ->where('user_id', $user->getKey())
            ->select('id', 'title', 'slug', 'image_path', 'created_at', 'updated_at')
            ->get()
            ->map(fn (Post $post) => $this->activityEntry(
                UserActivityType::Posted,
                $post->title,
                route('single.post', $post->slug),
                $post->image_url,
                $post->created_at,
            ));
    }
    /**
     * Get the user's comment and reply activity.
     *
     * @param  \App\Models\User  $user
     * @param  \App\DTOs\User\UserActivityDTO  $dto
     * @return \Illuminate\Support\Collection<int, array{type: \App\Enums\UserActivityType, title: string, url: string, image_url: string|null, date: \Carbon\Carbon}>
     */
    public function getActivityComments(User $user, UserActivityDTO $dto): Collection
    {
        if (! $dto->wants(UserActivityType::Commented, UserActivityType::Replied)) {
            return collect();
        }

        return Comment::query()
            ->where('user_id', $user->getKey())
            ->whereHas('post')
            ->whereDoesntHave('mentions')
            ->with('post:id,slug,title,image_path,updated_at')
            ->select('id', 'uuid', 'created_at', 'parent_id', 'post_id')
            ->when($dto->type === UserActivityType::Commented, fn ($query) => $query->whereNull('parent_id'))
            ->when($dto->type === UserActivityType::Replied, fn ($query) => $query->whereNotNull('parent_id'))
            ->get()
            ->filter(fn (Comment $comment) => $comment->post !== null)
            ->map(function (Comment $comment) {
                $type = $comment->parent_id
                    ? UserActivityType::Replied
                    : UserActivityType::Commented;

                return $this->activityEntry(
                    $type,
                    $comment->post->title,
                    route('single.post', $comment->post->slug) . $type->anchor($comment->uuid),
                    $comment->post->image_url,
                    $comment->created_at,
                );
            });
    }
    /**
     * Get the user's mention activity.
     *
     * @param  \App\Models\User  $user
     * @param  \App\DTOs\User\UserActivityDTO  $dto
     * @return \Illuminate\Support\Collection<int, array{type: \App\Enums\UserActivityType, title: string, url: string, image_url: string|null, date: \Carbon\Carbon}>
     */
    public function getActivityMentions(User $user, UserActivityDTO $dto): Collection
    {
        if (! $dto->wants(UserActivityType::Mentioned)) {
            return collect();
        }

        return Comment::query()
            ->where('user_id', $user->getKey())
            ->whereHas('post')
            ->whereHas('mentions')
            ->with('post:id,slug,title,image_path,updated_at')
            ->select('id', 'uuid', 'created_at', 'post_id')
            ->get()
            ->filter(fn (Comment $comment) => $comment->post !== null)
            ->map(fn (Comment $comment) => $this->activityEntry(
                UserActivityType::Mentioned,
                $comment->post->title,
                route('single.post', $comment->post->slug) . UserActivityType::Mentioned->anchor($comment->uuid),
                $comment->post->image_url,
                $comment->created_at,
            ));
    }
    /**
     * Get the user's like activity.
     *
     * @param  \App\Models\User  $user
     * @param  \App\DTOs\User\UserActivityDTO  $dto
     * @return \Illuminate\Support\Collection<int, array{type: \App\Enums\UserActivityType, title: string, url: string, image_url: string|null, date: \Carbon\Carbon}>
     */
    public function getActivityLikes(User $user, UserActivityDTO $dto): Collection
    {
        if (! $dto->wants(UserActivityType::Liked)) {
            return collect();
        }

        return Like::query()
            ->where('user_id', $user->getKey())
            ->whereHas('post')
            ->with('post:id,slug,title,image_path,updated_at')
            ->select('id', 'created_at', 'post_id')
            ->get()
            ->filter(fn (Like $like) => $like->post !== null)
            ->map(fn (Like $like) => $this->activityEntry(
                UserActivityType::Liked,
                $like->post->title,
                route('single.post', $like->post->slug),
                $like->post->image_url,
                $like->created_at,
            ));
    }
    /**
     * Get the user's follow activity, censoring the target when the list is hidden.
     *
     * @param  \App\Models\User  $user
     * @param  \App\DTOs\User\UserActivityDTO  $dto
     * @return \Illuminate\Support\Collection<int, array{type: \App\Enums\UserActivityType, title: string, url: string|null, image_url: string|null, date: \Carbon\Carbon}>
     */
    public function getActivityFollows(User $user, UserActivityDTO $dto): Collection
    {
        if (! $dto->wants(UserActivityType::Followed)) {
            return collect();
        }

        $hideTarget = $this->hidesFollowingTargets($user, $dto->viewer);

        return $user->followings()
            ->withPivot(['status', 'created_at'])
            ->select('users.id', 'users.name', 'users.username', 'users.avatar')
            ->get()
            ->map(fn (User $target) => $this->activityEntry(
                UserActivityType::Followed,
                $hideTarget ? 'someone' : $target->name,
                $hideTarget ? null : route('profile.home', $target->username),
                $hideTarget ? null : $target->avatar_url,
                Carbon::parse($target->pivot->created_at),
            ));
    }

    /**
     * Shape a single activity row.
     *
     * @param  \App\Enums\UserActivityType  $type
     * @param  string  $title
     * @param  string|null  $url
     * @param  string|null  $imageUrl
     * @param  \DateTimeInterface|string|null  $date
     * @return array{type: \App\Enums\UserActivityType, title: string, url: string|null, image_url: string|null, date: \Carbon\Carbon}
     */
    private function activityEntry(
        UserActivityType $type,
        string $title,
        ?string $url,
        ?string $imageUrl,
        mixed $date
    ): array {
        return [
            'type'      => $type,
            'title'     => $title,
            'url'       => $url,
            'image_url' => $imageUrl,
            'date'      => Carbon::parse($date),
        ];
    }

    /**
     * Determine whether the followed user must be censored according to user privacy setting.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User|null  $viewer
     * @return bool
     */
    private function hidesFollowingTargets(User $user, ?User $viewer): bool
    {
        if ($viewer !== null && $viewer->is($user)) {
            return false;
        }

        return $user->profile?->hidesFollowingList() ?? false;
    }
}
