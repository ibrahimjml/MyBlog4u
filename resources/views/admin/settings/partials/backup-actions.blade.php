@php /** @var string $file */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('backup.download')
      <x-dropdown-item :href="route('admin.settings.backup.download', ['file' => $file])" icon="fa-download" variant="info">
        Download backup
      </x-dropdown-item>
    @endcan

    @can('backup.delete')
      <x-dropdown-item
        :action="route('admin.settings.backup.destroy', ['file' => $file])"
        method="DELETE"
        confirm="Are you sure you want to delete this backup?"
        icon="fa-trash"
        variant="danger">
        Delete backup
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
