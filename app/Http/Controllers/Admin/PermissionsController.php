<?php

namespace App\Http\Controllers\Admin;

use App\Actions\SyncAllPermissionsAction;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Fluent;

class PermissionsController extends Controller
{
      public function __construct()
{
    $this->middleware('permission:permission.view')->only('index');
    $this->middleware('permission:permission.create')->only('store');
    $this->middleware('permission:permission.update')->only(['update', 'sync']);
    $this->middleware('permission:permission.delete')->only('destroy');
}
    public function index()
    {
      return view('admin.permissions.permissions', [
            'permissions' => Permission::orderBy('module')
                          ->filter(new Fluent(request()->only('search','sort','module')))
                          ->get()
                          ->groupBy('module'),
              'modules' => Permission::distinct()
                            ->whereNotNull('module')
                            ->pluck('module')
                            ->toArray()          
               ]);
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
          'name' =>'required|string|unique:permissions,name',
          'module' => 'required|string',
          'description' => 'sometimes|nullable|string'
             ]);
        $permission = Permission::create($fields);
        return response()->json([
            'added'=>true,
            'Permission' => $permission->name
           ]);
       }

  
    public function update(Request $request, string $id)
    {
      $permission = Permission::findOrFail($id);
      $fields = $request->validate([
           'name' =>'required|string|unique:permissions,name,'. $id,
           'module' => 'required|string',
           'description' => 'sometimes|nullable|string'
    ]);
    $permission->update($fields);
    return response()->json([
      'edited'=>true,
      'message' => "Permission {$permission->name} updated",
    ]);
    }

    public function sync(SyncAllPermissionsAction $action)
    {
        $result = $action->sync();
        Cache::tags(['user_permissions', 'user_roles', 'has_any_role'])->flush();
        
        return response()->json([
            'synced'  => true,
            'message' => "Permissions synced. Total: {$result['total']}, created: {$result['created']}, updated: {$result['updated']}.",
            'result'  => $result,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
      $permission = Permission::find( $id );
      $permission->roles()->detach();
      $permission->delete();
    Cache::tags(['user_permissions', 'user_roles', 'has_any_role'])->flush();
    return response()->json([
      'deleted' => true,
      'message' => "permission {$permission->name} deleted"
  ]);
    }
}
