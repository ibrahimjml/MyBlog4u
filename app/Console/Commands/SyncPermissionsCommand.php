<?php

namespace App\Console\Commands;

use App\Actions\SyncAllPermissionsAction;
use Illuminate\Console\Command;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'myblog4u:permission:sync';

    protected $description = 'Sync permissions declared in config/permission.php into the database';

    public function handle(SyncAllPermissionsAction $action): int
    {
        $result = $action->sync();

        $this->info("Permissions synced. Total: {$result['total']}, created: {$result['created']}, updated: {$result['updated']}.");

        return self::SUCCESS;
    }
}
