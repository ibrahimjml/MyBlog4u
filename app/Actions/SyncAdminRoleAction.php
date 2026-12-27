<?php

namespace App\Actions;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SyncAdminRoleAction
{
    public function handle(): Role
    {
        $adminRole = DB::transaction(function () {
            foreach (UserRole::cases() as $role) {
                Role::query()->firstOrCreate(['name' => $role->value]);
            }

            $adminRole = Role::query()
                ->where('name', UserRole::ADMIN->value)
                ->firstOrFail();

            $adminRole->permissions()->sync(Permission::query()->pluck('id')->all());

            User::query()
                ->where('is_admin', true)
                ->each(fn (User $user) => $user->roles()->syncWithoutDetaching([$adminRole->id]));

            return $adminRole;
        });

        Cache::tags(['user_permissions', 'user_roles', 'has_any_role'])->flush();

        return $adminRole;
    }
}
