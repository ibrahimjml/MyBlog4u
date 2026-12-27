<?php

namespace App\Actions;

use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SyncAllPermissionsAction
{
    public function execute(): array
    {
        return $this->sync();
    }

    public function sync(): array
    {
        $discovered = $this->discover();
        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($discovered, &$created, &$updated) {
            foreach ($discovered as $item) {
                $permission = Permission::query()->firstOrNew(['name' => $item['name']]);
                $isNew = ! $permission->exists;

                $permission->fill([
                    'slug'        => $permission->slug ?: Str::slug($item['name']),
                    'module'      => $item['module'],
                    'description' => $item['description'],
                ]);
                $permission->save();

                if ($isNew) {
                    $created++;
                } else {
                    $updated++;
                }
            }
        });

        return [
            'created' => $created,
            'updated' => $updated,
            'total'   => count($discovered),
        ];
    }

    public function discover(): array
    {
        $modules = config('permission.modules', []);

        if (! is_array($modules)) {
            return [];
        }

        $discovered = [];

        foreach ($modules as $moduleName => $module) {
            $permissions = is_array($module) && array_key_exists('permissions', $module)
                ? $module['permissions']
                : $module;

            if (! is_array($permissions)) {
                continue;
            }

            foreach ($permissions as $permissionName => $description) {

                $permissionName = is_string($permissionName) ? trim($permissionName) : '';

                if ($permissionName === '') {
                    continue;
                }

                $discovered[$permissionName] = [
                    'name'        => $permissionName,
                    'module'      => $moduleName,
                    'description' => is_string($description) ? $description : null,
                ];
            }
        }

        return array_values($discovered);
    }
}
