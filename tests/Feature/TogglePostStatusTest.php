<?php

namespace Tests\Feature;

use App\Actions\Blog\TogglePostStatusAction;
use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use App\Notifications\FollowingPostCreatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;
use Tests\TestCase;

class TogglePostStatusTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(PostStatus $status): Post
    {
        $user = User::factory()->create();

        return Post::create([
            'title' => 'Toggle me',
            'short_excerpt' => 'A short excerpt for the toggle test.',
            'description' => 'The body of the toggle test post.',
            'user_id' => $user->id,
            'status' => $status->value,
            'published_at' => $status === PostStatus::PUBLISHED ? now() : null,
        ]);
    }

    public function test_unpublishing_a_post_removes_its_created_notifications(): void
    {
        $post = $this->makePost(PostStatus::PUBLISHED);

        DatabaseNotification::create([
            'id' => (string) Str::uuid(),
            'type' => FollowingPostCreatedNotification::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $post->user_id,
            'data' => [
                'postedby_id' => $post->user_id,
                'post_id' => $post->id,
            ],
        ]);

        $this->assertDatabaseCount('notifications', 1);

        $updated = app(TogglePostStatusAction::class)->execute($post);

        $this->assertSame(PostStatus::DRAFT, $updated->status);
        $this->assertNull($updated->published_at);
        $this->assertDatabaseCount('notifications', 0);
    }
}
