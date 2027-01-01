@php /** @var \App\Models\Permission $permission */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('permission.update')
      <x-dropdown-item
        class="permissionedit"
        data-name="{{ $permission->name }}"
        data-id="{{ $permission->id }}"
        data-module="{{ $permission->module }}"
        data-description="{{ $permission->description }}"
        icon="fa-pen"
        variant="info">
        Edit permission
      </x-dropdown-item>
    @endcan

    @can('permission.delete')
      <x-dropdown-item
        :action="route('admin.permissions.destroy', $permission->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this permission?"
        icon="fa-trash"
        variant="danger">
        Delete permission
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
