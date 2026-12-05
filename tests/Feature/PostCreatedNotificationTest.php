<?php

namespace Tests\Feature;

use App\Enums\FollowerStatus;
use App\Enums\NotificationType;
use App\Enums\PostStatus;
use App\Events\PostCreatedEvent;
use App\Listeners\SendPostNotification;
use App\Models\AdminNotificationSetting;
use App\Models\Post;
use App\Models\User;
use App\Notifications\FollowingPostCreatedNotification;
use App\Notifications\PostApprovedNotification;
use App\Services\Admin\PostsService;
use App\Support\BentoQuota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PostCreatedNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Notification::fake();
    }

    private function makePost(User $creator): Post
    {
        return Post::create([
            'title' => 'A brand new post',
            'short_excerpt' => 'A short excerpt for the notification test.',
            'description' => 'The body of the notification test post.',
            'user_id' => $creator->id,
            'status' => PostStatus::PUBLISHED->value,
            'published_at' => now(),
        ]);
    }

    private function follow(User $creator, User $follower): void
    {
        $creator->followers()->attach($follower->id, [
            'status' => FollowerStatus::ACCEPTED->value,
        ]);
    }

    public function test_creator_and_followers_are_notified_within_bento_limits(): void
    {
        config(['posts.notifications.chunk_size' => 5]);

        $creator = User::factory()->create();
        $followers = User::factory()->count(12)->create();

        $followers->each(fn (User $follower) => $this->follow($creator, $follower));

        $post = $this->makePost($creator);

        app(SendPostNotification::class)->handle(new PostCreatedEvent($post));

        Notification::assertSentTo($creator, PostApprovedNotification::class);

        foreach ($followers as $follower) {
            Notification::assertSentTo(
                $follower,
                FollowingPostCreatedNotification::class,
                fn ($notification, $channels) => in_array('database', $channels, true)
                    && ! in_array('mail', $channels, true)
            );
        }

        $mailRecipients = $followers->filter(
            fn (User $follower) => Notification::sent(
                $follower,
                FollowingPostCreatedNotification::class,
                fn ($notification, $channels) => in_array('mail', $channels, true)
            )->isNotEmpty()
        );

        $this->assertCount(10, $mailRecipients);
        $this->assertSame(10, BentoQuota::used());
    }

    public function test_creator_is_not_notified_about_their_own_post_as_a_follower(): void
    {
        $creator = User::factory()->create();
        $this->follow($creator, $creator);

        $post = $this->makePost($creator);

        app(SendPostNotification::class)->handle(new PostCreatedEvent($post));

        Notification::assertSentToTimes($creator, PostApprovedNotification::class, 1);
        Notification::assertNotSentTo($creator, FollowingPostCreatedNotification::class);
    }

    public function test_admin_is_not_notified_twice_when_also_a_follower(): void
    {
        $creator = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);

        AdminNotificationSetting::create([
            'user_id' => $admin->id,
            'type' => NotificationType::POSTCREATED->value,
            'is_enabled' => true,
        ]);

        $this->follow($creator, $admin);

        $post = $this->makePost($creator);

        app(SendPostNotification::class)->handle(new PostCreatedEvent($post));

        Notification::assertSentToTimes($admin, FollowingPostCreatedNotification::class, 1);
    }

    public function test_admin_approval_notifies_the_post_author(): void
    {
        $creator = User::factory()->create();
        $post = Post::create([
            'title' => 'Waiting for approval',
            'short_excerpt' => 'A short excerpt for the approval test.',
            'description' => 'The body of the approval test post.',
            'user_id' => $creator->id,
            'status' => PostStatus::PENDING->value,
        ]);

        app(PostsService::class)->updateStatus($post, PostStatus::PUBLISHED);

        Notification::assertSentTo($creator, PostApprovedNotification::class);
    }

    public function test_approval_notification_is_broadcast_when_enabled(): void
    {
        config(['broadcasting.enabled' => true]);

        $creator = User::factory()->create();
        $post = $this->makePost($creator);

        app(SendPostNotification::class)->handle(new PostCreatedEvent($post));

        Notification::assertSentTo(
            $creator,
            PostApprovedNotification::class,
            fn ($notification, $channels) => in_array('database', $channels, true)
                && in_array('broadcast', $channels, true)
        );
    }
}
