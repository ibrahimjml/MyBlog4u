@php /** @var \App\Models\Category $category */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('category.update')
      <x-dropdown-item
        class="catsedit"
        data-name="{{ $category->name }}"
        data-id="{{ $category->id }}"
        icon="fa-pen"
        variant="info">
        Edit category
      </x-dropdown-item>
    @endcan

    @can('category.feature')
      <x-dropdown-item
        :action="route('admin.categories.feature', $category->id)"
        method="PUT"
        confirm="Toggle featured status?"
        icon="fa-star"
        variant="warning">
        {{ $category->is_featured ? 'Unfeature category' : 'Feature category' }}
      </x-dropdown-item>
    @endcan

    @can('category.delete')
      <x-dropdown-item
        :action="route('admin.categories.delete', $category->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this category?"
        icon="fa-trash"
        variant="danger">
        Delete category
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
