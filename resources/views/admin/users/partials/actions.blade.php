@php /** @var \App\Models\User $user */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('activate', $user)
      @if (is_null($user->activation?->completed_at))
        <x-dropdown-item
          :action="route('admin.users.activate', $user)"
          method="PATCH"
          confirm="Activate {{ $user->name }}?"
          icon="fa-power-off"
          variant="success">
          Activate user
        </x-dropdown-item>
      @endif
    @endcan

    @can('updateAny', $user)
      <x-dropdown-item
        class="editusers"
        data-user="{{ json_encode([
          'id' => $user->id,
          'name' => $user->name,
          'username' => $user->username,
          'email' => $user->email,
          'age' => $user->age,
          'phone' => $user->phone,
          'selectedRole' => $user->roles->first()?->name,
          'permissions' => $user->userPermissions->pluck('id')->toArray(),
        ]) }}"
        data-update-url="{{ route('admin.users.update', $user) }}"
        icon="fa-pen"
        variant="info">
        Edit user
      </x-dropdown-item>
    @endcan

    @can('block', $user)
      <x-dropdown-item
        :action="route('admin.users.block', $user->id)"
        method="PUT"
        :confirm="'Are you sure you want to '.($user->is_blocked ? 'unblock' : 'block').' '.$user->name.'?'"
        :icon="$user->is_blocked ? 'fa-undo' : 'fa-ban'"
        variant="warning">
        {{ $user->is_blocked ? 'Unblock user' : 'Block user' }}
      </x-dropdown-item>
    @endcan

    @can('deleteAny', $user)
      <x-dropdown-item
        :action="route('admin.users.delete', $user)"
        method="DELETE"
        confirm="Are you sure you want to delete this user?"
        icon="fa-trash"
        variant="danger">
        Delete user
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
