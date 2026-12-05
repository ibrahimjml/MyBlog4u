<?php

namespace Tests\Feature;

use App\Actions\Blog\DeletePostAction;
use App\Actions\Blog\PurgePostAction;
use App\Actions\Blog\RestorePostAction;
use App\Jobs\DeletePostContentJob;
use App\Models\Post;
use App\Models\User;
use App\Rules\FutureScheduleDate;
use App\Support\UserTimezone;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class PostSchedulingAndRescueTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(): Post
    {
        $user = User::factory()->create();

        return Post::create([
            'title' => 'Rescue me',
            'slug' => 'rescue-me-'.uniqid(),
            'short_excerpt' => 'A short excerpt for the rescue test.',
            'description' => 'The body of the rescue test post.',
            'user_id' => $user->id,
            'status' => \App\Enums\PostStatus::PUBLISHED->value,
            'trashed_at' => null,
        ]);
    }

    public function test_scheduled_time_is_converted_from_user_timezone_to_app_timezone(): void
    {
        $this->app['request']->merge(['timezone' => 'America/New_York']);

        $converted = app(UserTimezone::class)->toApp('2026-12-05 15:00');

        $this->assertSame(config('app.timezone'), $converted->timezoneName);
        $this->assertSame('2026-12-05 22:00', $converted->format('Y-m-d H:i'));
    }

    public function test_schedule_date_cannot_be_more_than_thirty_days_ahead(): void
    {
        $this->app['request']->merge(['timezone' => config('app.timezone')]);

        $rule = new FutureScheduleDate();
        $failure = null;

        $rule->validate(
            'scheduled_at',
            CarbonImmutable::now()->addDays(31)->format('Y-m-d H:i'),
            function (string $message) use (&$failure) {
                $failure = $message;
            }
        );

        $this->assertNotNull($failure);
    }

    public function test_deleting_a_post_trashes_it_and_queues_the_rescue_job(): void
    {
        Bus::fake();

        $post = $this->makePost();

        $trashed = app(DeletePostAction::class)->execute($post);

        $this->assertNotNull($trashed?->trashed_at);
        $this->assertDatabaseHas('posts', ['id' => $post->id]);
        Bus::assertDispatched(DeletePostContentJob::class);
    }

    public function test_restoring_a_post_cancels_the_pending_purge(): void
    {
        $post = $this->makePost();

        $trashed = app(DeletePostAction::class)->execute($post);
        $this->assertTrue(app(RestorePostAction::class)->execute($trashed));

        (new DeletePostContentJob($post->id))->handle(app(PurgePostAction::class));

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
        $this->assertNull($post->fresh()->trashed_at);
    }

    public function test_rescue_job_purges_the_post_after_the_rescue_window(): void
    {
        $post = $this->makePost();
        $post->forceFill(['trashed_at' => now()->subSeconds(Post::RESCUE_FOR_SECONDS + 1)])->save();

        (new DeletePostContentJob($post->id))->handle(app(PurgePostAction::class));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_rescue_job_does_not_purge_while_the_rescue_window_is_open(): void
    {
        $post = $this->makePost();
        $post->forceFill(['trashed_at' => now()])->save();

        (new DeletePostContentJob($post->id))->handle(app(PurgePostAction::class));

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_undo_toast_renders_while_the_rescue_window_is_open(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->withSession([
            'undo_post' => [
                'slug' => 'rescue-me',
                'title' => 'Rescue me',
                'seconds' => Post::RESCUE_FOR_SECONDS,
                'expires_at' => now()->addSeconds(Post::RESCUE_FOR_SECONDS)->timestamp,
            ],
        ])->get(route('dashboard.posts'))
            ->assertOk()
            ->assertSee('undoPostToast', false)
            ->assertSee('Rescue me');
    }
}
