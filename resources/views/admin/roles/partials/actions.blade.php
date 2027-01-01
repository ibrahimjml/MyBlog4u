@php /** @var \App\Models\Role $role */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('role.update')
      <x-dropdown-item
        class="roleedit"
        data-name="{{ $role->name }}"
        data-id="{{ $role->id }}"
        data-permissions="{{ json_encode($role->permissions->pluck('id')->toArray()) }}"
        icon="fa-pen"
        variant="info">
        Edit role
      </x-dropdown-item>
    @endcan

    @can('role.delete')
      <x-dropdown-item
        :action="route('admin.roles.destroy', $role->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this role?"
        icon="fa-trash"
        variant="danger">
        Delete role
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
