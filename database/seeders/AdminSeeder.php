<?php

namespace Database\Seeders;

use App\Actions\CreateSuperUserAction;
use App\Actions\SyncAdminRoleAction;
use App\Actions\SyncAllPermissionsAction;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // sync all permissions
       app(SyncAllPermissionsAction::class)->sync();
       
      // create admin user
       $admin =  app(CreateSuperUserAction::class)->handle([
            'name'     => 'admin',
            'username' => config('demo.admin.username'),
            'email'    => config('demo.admin.email'),
            'password' => config('demo.admin.password'),
        ]);

      // sync admin role with permissions
      $adminRole = app(SyncAdminRoleAction::class)->handle();;

      $admin->roles()->syncWithoutDetaching([$adminRole->id]);
    }
}
