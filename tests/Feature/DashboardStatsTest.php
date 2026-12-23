<?php

namespace Tests\Feature;

use App\Enums\Dashboard\StatsPeriod;
use App\Enums\FollowerStatus;
use App\Enums\PostStatus;
use App\Helpers\UserStatsMenuHelper;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Permission;
use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use App\Repositories\Interfaces\DashboardInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(User $user, array $overrides = []): Post
    {
        $title = $overrides['title'] ?? 'Dashboard test post';

        return Post::create(array_merge([
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'short_excerpt' => 'A short excerpt for the dashboard test.',
            'description' => 'The body of the dashboard test post.',
            'user_id' => $user->id,
            'status' => PostStatus::PUBLISHED->value,
            'published_at' => now(),
            'views' => 0,
            'likes_count' => 0,
        ], $overrides));
    }

    public function test_overview_displays_filtered_and_searched_posts(): void
    {
        $owner = User::factory()->create();
        $this->makePost($owner, ['title' => 'Alpha published post']);
        $this->makePost($owner, [
            'title' => 'Beta draft post',
            'status' => PostStatus::DRAFT->value,
            'published_at' => null,
        ]);

        $response = $this->actingAs($owner)->get(route('dashboard.index', [
            'tab' => 'published',
            'search' => 'Alpha',
            'sort' => 'most-viewed',
        ]));

        $response->assertOk()
            ->assertSee('Alpha published post')
            ->assertDontSee('Beta draft post');
    }

    public function test_overview_sorts_posts_by_most_viewed(): void
    {
        $owner = User::factory()->create();
        $this->makePost($owner, ['title' => 'Low views post', 'views' => 5]);
        $this->makePost($owner, ['title' => 'High views post', 'views' => 50]);

        $response = $this->actingAs($owner)->get(route('dashboard.index', ['sort' => 'most-viewed']));

        $response->assertOk()
            ->assertSeeInOrder(['High views post', 'Low views post']);
    }

    public function test_owner_can_view_post_stats(): void
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();
        $post = $this->makePost($owner, ['title' => 'Stats post', 'views' => 2]);

        Like::create(['user_id' => $viewer->id, 'post_id' => $post->id]);
        Comment::create(['user_id' => $viewer->id, 'post_id' => $post->id, 'content' => 'Nice post']);
        PostView::create(['viewer_id' => $viewer->id, 'post_id' => $post->id]);

        $response = $this->actingAs($owner)->get(route('dashboard.post.stats', $post));

        $response->assertOk()
            ->assertSee('Stats post')
            ->assertSee('Post views')
            ->assertSee('Post likes')
            ->assertSee('Post comments');
    }

    public function test_other_user_cannot_view_post_stats(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = $this->makePost($owner);

        $this->actingAs($other)
            ->get(route('dashboard.post.stats', $post))
            ->assertForbidden();
    }

    public function test_user_with_post_view_permission_can_view_post_stats(): void
    {
        $owner = User::factory()->create();
        $moderator = User::factory()->create();
        $post = $this->makePost($owner);

        $permission = Permission::firstOrCreate(
            ['name' => 'post.view'],
            ['slug' => Str::slug('post.view')],
        );
        $moderator->userPermissions()->attach($permission->id);

        $this->actingAs($moderator)
            ->get(route('dashboard.post.stats', $post))
            ->assertOk();
    }

    public function test_stats_page_renders_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard.stats'))
            ->assertOk()
            ->assertSee('Your Audience')
            ->assertSee('Profile views')
            ->assertSee('All time');
    }

    public function test_user_stats_exclude_blocked_followers(): void
    {
        $owner = User::factory()->create();
        $visibleFollower = User::factory()->create();
        $blockedFollower = User::factory()->create(['is_blocked' => true]);

        foreach ([$visibleFollower, $blockedFollower] as $follower) {
            $owner->followers()->attach($follower->id, [
                'status' => FollowerStatus::ACCEPTED->value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $stats = app(DashboardInterface::class)->getUserStats($owner, StatsPeriod::WEEK);

        $this->assertSame(1, $stats['summary']['followers']);
        $this->assertSame(1, array_sum($stats['charts']['followers']['series'][0]['data']));
    }

    public function test_user_stats_menu_helper_groups_status_and_stats_cards(): void
    {
        $groups = UserStatsMenuHelper::getGroups([
            'total_published_posts' => 4,
            'total_pending_posts' => 2,
            'total_draft_posts' => 1,
            'total_scheduled_posts' => 3,
            'total_likes' => 10,
            'total_post_comments' => 5,
            'total_post_views' => 100,
        ]);

        $this->assertSame(['statuses', 'stats'], array_column($groups, 'title'));
        $this->assertCount(4, $groups[0]['items']);
        $this->assertCount(3, $groups[1]['items']);
        $this->assertSame(10, $groups[1]['items'][0]['value']);
        $this->assertSame(5, $groups[1]['items'][1]['value']);
        $this->assertSame(100, $groups[1]['items'][2]['value']);
    }
}
