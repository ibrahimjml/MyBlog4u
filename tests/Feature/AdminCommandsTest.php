<?php

namespace Tests\Feature;

use App\Enums\BookmarkList\DefaultBookmarkList;
use App\Enums\ReportReason;
use App\Enums\UserRole;
use App\Models\BookmarkList;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCommandsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_role_permission_command_creates_roles_and_syncs_admin(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->artisan('myblog4u:sync:all')
            ->assertSuccessful();

        foreach (UserRole::cases() as $role) {
            $this->assertDatabaseHas('roles', ['name' => $role->value]);
        }

        $adminRole = Role::where('name', UserRole::ADMIN->value)->firstOrFail();

        $this->assertSame(
            Permission::count(),
            $adminRole->permissions()->count()
        );
        $this->assertTrue($admin->fresh()->roles()->whereKey($adminRole->id)->exists());
    }

    public function test_create_user_command_creates_an_admin_user(): void
    {
        $this->artisan('myblog4u:create:user')
            ->expectsQuestion('Name', 'Super Admin')
            ->expectsQuestion('Email address', 'super@example.com')
            ->expectsQuestion('Username', 'superadmin')
            ->expectsQuestion('Password', 'secret123')
            ->assertSuccessful();

        $user = User::where('username', 'superadmin')->firstOrFail();

        $this->assertSame('Super Admin', $user->name);
        $this->assertSame('super@example.com', $user->email);
        $this->assertTrue((bool) $user->is_admin);
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertTrue($user->activation()->where('completed', true)->exists());
        $this->assertTrue($user->profile()->exists());
        $this->assertTrue($user->roles()->where('name', UserRole::ADMIN->value)->exists());
        $this->assertSame(Permission::count(), $user->roles()->first()->permissions()->count());
    }
    public function test_user_cannot_report_another_users_private_default_list(): void
    {
        $user = User::factory()->create();
        $list = BookmarkList::factory()->create([
            'name' => DefaultBookmarkList::default(),
            'slug' => DefaultBookmarkList::default()->slug(),
            'is_public' => false,
        ]);

        $this->assertFalse($list->isOwnedBy($user));

        $this->actingAs($user)
            ->postJson(route('bookmark-list.report', ['bookmarkList' => $list->list_id]), [
                'report_reason' => ReportReason::Spam->value,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('reports', 0);
    }
}
