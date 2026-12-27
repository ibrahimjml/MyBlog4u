<?php

namespace App\Console\Commands;

use App\Actions\SyncAdminRoleAction;
use App\Actions\SyncAllPermissionsAction;
use Illuminate\Console\Command;

class SyncRolePermissionCommand extends Command
{
    protected $signature = 'myblog4u:sync:all';

    protected $description = 'Create roles and permissions and sync to admin';

    public function handle(
        SyncAllPermissionsAction $syncAllPermissionsAction,
        SyncAdminRoleAction $syncAdminRoleAction,
    ): int {
        $result = $syncAllPermissionsAction->sync();
        $adminRole = $syncAdminRoleAction->handle();

        $this->info("Permissions synced. Total: {$result['total']}, created: {$result['created']}, updated: {$result['updated']}.");
        $this->info("Admin role synced with {$adminRole->permissions()->count()} permission(s).");

        return self::SUCCESS;
    }
}
