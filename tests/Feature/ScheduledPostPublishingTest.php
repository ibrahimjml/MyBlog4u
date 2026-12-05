<?php

namespace Tests\Feature;

use App\Actions\Blog\CreatePostAction;
use App\Actions\Blog\PublishScheduledPostAction;
use App\DTOs\CreatePostDTO;
use App\Enums\PostStatus;
use App\Events\ActiveSessionActivityEvent;
use App\Events\PostCreatedEvent;
use App\Jobs\PublishScheduledPostJob;
use App\Models\Post;
use App\Models\PostModeration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ScheduledPostPublishingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Event::fake([PostCreatedEvent::class, ActiveSessionActivityEvent::class]);
    }

    private function makePost(array $attributes = []): Post
    {
        $user = User::factory()->create();

        return Post::create(array_merge([
            'title' => 'Scheduled post title',
            'slug' => 'scheduled-'.uniqid(),
            'short_excerpt' => 'A short excerpt for the scheduled post.',
            'description' => 'The body of the scheduled post.',
            'user_id' => $user->id,
            'status' => PostStatus::SCHEDULED->value,
            'scheduled_at' => now()->subMinute(),
        ], $attributes));
    }

    public function test_creating_scheduled_post_keeps_it_private_and_does_not_notify(): void
    {
        PostModeration::query()->create([
            'enable_post_submission' => true,
            'enable_auto_approve' => true,
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $dto = new CreatePostDTO(
            title: 'A scheduled article',
            shortExcerpt: 'A short excerpt for the scheduled article.',
            description: 'The body of the scheduled article.',
            image: null,
            allowComments: true,
            userId: $user->id,
            hashtags: null,
            categories: [],
            status: PostStatus::SCHEDULED,
            scheduledAt: now()->addHour(),
        );

        $post = app(CreatePostAction::class)->execute($dto);

        $this->assertNotNull($post);
        $this->assertSame(PostStatus::SCHEDULED, $post->status);
        $this->assertNotNull($post->scheduled_at);
        $this->assertNull($post->published_at);
        Event::assertNotDispatched(PostCreatedEvent::class);
    }

    public function test_due_scheduled_post_is_published_when_auto_approve_enabled(): void
    {
        PostModeration::query()->create([
            'enable_post_submission' => true,
            'enable_auto_approve' => true,
        ]);

        $post = $this->makePost();

        $published = app(PublishScheduledPostAction::class)->execute($post);

        $this->assertNotNull($published);
        $this->assertSame(PostStatus::PUBLISHED, $published->status);
        $this->assertNull($published->scheduled_at);
        $this->assertNotNull($published->published_at);
        Event::assertDispatched(PostCreatedEvent::class);
    }

    public function test_due_scheduled_post_respects_moderation_at_publish_time(): void
    {
        PostModeration::query()->create([
            'enable_post_submission' => true,
            'enable_auto_approve' => false,
        ]);

        $post = $this->makePost();

        $published = app(PublishScheduledPostAction::class)->execute($post);

        $this->assertNotNull($published);
        $this->assertSame(PostStatus::PENDING, $published->status);
        $this->assertNull($published->published_at);
        $this->assertNull($published->scheduled_at);
        Event::assertNotDispatched(PostCreatedEvent::class);
    }

    public function test_future_scheduled_post_is_not_published_early(): void
    {
        PostModeration::query()->create([
            'enable_post_submission' => true,
            'enable_auto_approve' => true,
        ]);

        $post = $this->makePost(['scheduled_at' => now()->addHour()]);

        $this->assertNull(app(PublishScheduledPostAction::class)->execute($post));
        $this->assertSame(PostStatus::SCHEDULED, $post->fresh()->status);
    }

    public function test_command_only_queues_due_posts(): void
    {
        Bus::fake();

        $this->makePost(['scheduled_at' => now()->subMinute()]);
        $this->makePost(['scheduled_at' => now()->addHour()]);

        $this->artisan('posts:publish-scheduled')->assertSuccessful();

        Bus::assertDispatchedTimes(PublishScheduledPostJob::class, 1);
    }
}
