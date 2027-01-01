<?php

namespace App\Services\Admin;

use App\Actions\CreateUserActivationAction;
use App\DTOs\Admin\CreateUserDTO;
use App\DTOs\Admin\UpdateUserDTO;
use App\Enums\UserRole;
use App\Models\Activation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Fluent;

class UsersService
{
    public function getStats(): array
    {
        $colors = ['bg-blue-600', 'bg-violet-600', 'bg-emerald-600', 'bg-amber-500', 'bg-red-600'];

        $cards = Role::query()
            ->withCount('users')
            ->orderBy('name')
            ->get()
            ->values()
            ->map(fn (Role $role, int $index) => [
                'label' => $role->name.' users',
                'value' => $role->users_count,
                'icon'  => 'fas fa-user-tag',
                'color' => $colors[$index % count($colors)],
                'url'   => route('admin.users.page', ['sort' => $role->name]),
            ])
            ->all();

        $cards[] = [
            'label' => 'Require Activation',
            'value' => Activation::query()->where('completed', false)->count(),
            'icon'  => 'fas fa-user-clock',
            'color' => 'bg-orange-500',
            'url'   => route('admin.users.page', ['activate' => 1]),
            'meta'  => 'users required activation',
        ];

        $cards[] = [
            'label' => 'Total Blocked',
            'value' => User::query()->where('is_blocked', true)->count(),
            'icon'  => 'fas fa-user-slash',
            'color' => 'bg-rose-600',
            'url'   => route('admin.users.page', ['blocked' => 1]),
        ];

        return $cards;
    }

    public function getUsers(array $filters)
    {
        $filter = new Fluent($filters);

  return User::with(['roles','roles.permissions','userPermissions','activation','profile','latestActiveSession']) 
                ->withCount([
                    'reportsSubmitted',
                    'postReportsReceived',
                    'profileReportsReceived',
                    'commentReportsReceived',
                    'bookmarkListReportsReceived',
                    'followings',
                    'followers',
                    'posts',
                    'likes',
                    'comments',
                    'bookmarkLists',
                    'activeSessions as active_sessions_count' => fn ($query) => $query->whereNull('logged_out_at'),
                ])
               ->latest()
               ->filter($filter)
               ->paginate(6)
               ->withQueryString();
    }

    public function createUser(CreateUserDTO $dto, CreateUserActivationAction $createUserActivationAction): User
    {

    $user = User::create([
         'name' => $dto->name,
         'username' => $dto->username,
         'email' => $dto->email,
         'phone' => $dto->phone,
         'age' => $dto->age,
        'password' => Hash::make($dto->password),
      ]);

       $createUserActivationAction->create($user, true);

      $this->syncRolesAndPermissions($user,$dto->roles,$dto->permissions ?? []);
      return $user;
    }

    public function updateUser(User $user,UpdateUserDTO $dto):User
    {
      $data =[
         'name' => $dto->name,
         'username' => $dto->username,
         'email' => $dto->email,
         'phone' => $dto->phone,
         'age' => $dto->age,
      ];
      if($dto->password){
        $data['password'] = Hash::make($dto->password);
      }

      $user->update($data);

       if ($dto->roles) {
            $this->syncRolesAndPermissions($user, $dto->roles, $dto->permissions ?? []);
        }

        return $user;
    }

    public function toggleStatus(User $user): bool
    {
      return $user->update(['is_blocked' => !$user->is_blocked]);
    }

    public function changeRole(User $user,string $roleName)
    {
       $role = Role::where('name', $roleName)->firstOrFail();
        $user->roles()->sync([$role->id]);
        
        if ($role->name !== UserRole::USER) {
            $user->userPermissions()->detach();
        }
        
    }

    public function deleteUser(User $user): bool|null
    {
       return $user->delete();
    }

    private function syncRolesAndPermissions(User $user,UserRole $role,array $permissions)
    {
       $roles = Role::where('name', $role->value)->first();

       $user->roles()->sync($roles->id);
        
        if ($role === UserRole::USER) {
            $user->userPermissions()->sync($permissions);
        } else {
            $user->userPermissions()->detach();
        }
    }
    }


