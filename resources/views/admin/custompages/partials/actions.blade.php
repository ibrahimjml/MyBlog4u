@php /** @var \App\Models\CustomPage $page */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('custompage.update')
      <x-dropdown-item :href="route('admin.custom-pages.edit', $page->id)" icon="fa-pen" variant="info">
        Edit page
      </x-dropdown-item>
    @endcan

    @can('custompage.delete')
      <x-dropdown-item
        :action="route('admin.custom-pages.delete', $page->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this page?"
        icon="fa-trash"
        variant="danger">
        Delete page
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
