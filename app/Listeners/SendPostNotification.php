<?php

namespace App\Listeners;

use App\Enums\NotificationType;
use App\Enums\PostStatus;
use App\Events\PostCreatedEvent;
use App\Models\Post;
use App\Models\User;
use App\Notifications\FollowingPostCreatedNotification;
use App\Notifications\PostApprovedNotification;
use App\Support\BentoQuota;
use App\Traits\AdminNotificationGate;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Notification;

class SendPostNotification implements ShouldQueue
{
    use AdminNotificationGate;

    public function handle(PostCreatedEvent $event): void
    {
        $post = $event->post->fresh() ?? $event->post;

        if ($post->status !== PostStatus::PUBLISHED) {
            return;
        }

        $creator = $post->user;

        $creator->notify(new PostApprovedNotification($post));

        $this->notifyFollowersInApp($creator, $post);
        $this->notifyAdminsInApp($creator, $post);
        $this->notifyRandomFollowersByMail($creator, $post);
    }

    private function notifyFollowersInApp(User $creator, Post $post): void
    {
        $this->followersQuery($creator)->chunkById(
            $this->chunkSize(),
            function ($followers) use ($creator, $post) {
                Notification::send(
                    $followers,
                    new FollowingPostCreatedNotification($creator, $post, ['database'])
                );
            },
            'users.id',
            'id'
        );
    }

    private function notifyAdminsInApp(User $creator, Post $post): void
    {
        User::query()
            ->where('is_admin', true)
            ->where('id', '!=', $creator->id)
            ->chunkById($this->chunkSize(), function ($admins) use ($creator, $post) {
                $admins = $admins->filter(
                    fn (User $admin) => $this->allow($admin, NotificationType::POSTCREATED)
                );

                Notification::send(
                    $admins,
                    new FollowingPostCreatedNotification($creator, $post, ['database'])
                );
            });
    }

    private function notifyRandomFollowersByMail(User $creator, Post $post): void
    {
        $available = BentoQuota::available();

        if ($available <= 0) {
            return;
        }

        $sample = $this->followersQuery($creator)
            ->inRandomOrder()
            ->limit(min($this->emailSampleSize(), $available))
            ->get();

        if ($sample->isEmpty()) {
            return;
        }

        Notification::send(
            $sample,
            new FollowingPostCreatedNotification($creator, $post, ['mail'])
        );

        BentoQuota::increment($sample->count());
    }

    private function followersQuery(User $creator): BelongsToMany
    {
        return $creator->followers()
            ->where('users.is_admin', false)
            ->where('users.id', '!=', $creator->id);
    }

    private function chunkSize(): int
    {
        return max(1, (int) config('posts.notifications.chunk_size', 100));
    }

    private function emailSampleSize(): int
    {
        return max(0, (int) config('posts.notifications.email_sample_size', 10));
    }
}
