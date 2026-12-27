<?php

namespace Tests\Feature;

use App\Actions\SyncAllPermissionsAction;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_action_syncs_permissions_from_config_and_is_idempotent(): void
    {
        config(['permission.modules' => [
            'Test Module' => [
                'permissions' => [
                    'test.view' => 'View tests',
                ],
            ],
            'Flat Module' => [
                'permissions' => [
                    'test.run' => 'Run tests',
                ],
            ],
        ]]);

        $action = app(SyncAllPermissionsAction::class);

        $first = $action->sync();

        $this->assertSame(2, $first['total']);
        $this->assertSame(2, $first['created']);
        $this->assertSame(0, $first['updated']);
        $this->assertDatabaseHas('permissions', [
            'name'        => 'test.view',
            'slug'        => 'testview',
            'module'      => 'Test Module',
            'description' => 'View tests',
        ]);

        $second = $action->sync();

        $this->assertSame(0, $second['created']);
        $this->assertSame(2, $second['updated']);
    }

    public function test_command_syncs_configured_permissions(): void
    {
        $total = count(app(SyncAllPermissionsAction::class)->discover());

        $this->artisan('myblog4u:permission:sync')
            ->assertSuccessful();

        $this->assertDatabaseCount('permissions', $total);
        $this->assertDatabaseHas('permissions', [
            'name'        => 'post.view',
            'module'      => 'Posts',
            'description' => 'View posts',
        ]);
    }

    public function test_admin_can_sync_permissions_from_page_endpoint(): void
    {
        config(['permission.modules' => [
            'Test Module' => [
                'permissions' => [
                    'test.view' => 'View tests',
                ],
            ],
        ]]);

        $user = User::factory()->create();
        $permissions = collect([
            ['name' => 'Access', 'slug' => 'access', 'module' => 'User'],
            ['name' => 'permission.update', 'slug' => 'permission-update', 'module' => 'Permissions'],
        ])->map(fn (array $attributes) => Permission::create($attributes));

        $user->userPermissions()->attach($permissions->pluck('id'));

        $this->actingAs($user)
            ->postJson(route('admin.permissions.sync'))
            ->assertOk()
            ->assertJson([
                'synced' => true,
                'result' => ['created' => 1, 'updated' => 0, 'total' => 1],
            ]);

        $this->assertDatabaseHas('permissions', ['name' => 'test.view']);
    }

    public function test_unauthorized_user_cannot_sync_permissions(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('admin.permissions.sync'))
            ->assertForbidden();
    }
}
