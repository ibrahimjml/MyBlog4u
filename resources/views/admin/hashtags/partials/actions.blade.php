@php /** @var \App\Models\Hashtag $hashtag */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('tag.update')
      <x-dropdown-item
        class="tagsedit"
        data-name="{{ $hashtag->name }}"
        data-id="{{ $hashtag->id }}"
        data-status="{{ $hashtag->status->value }}"
        icon="fa-pen"
        variant="info">
        Edit tag
      </x-dropdown-item>
    @endcan

    @can('tag.feature')
      <x-dropdown-item
        :action="route('admin.tags.feature', $hashtag->id)"
        method="PUT"
        confirm="Toggle featured status?"
        icon="fa-star"
        variant="warning">
        {{ $hashtag->is_featured ? 'Unfeature tag' : 'Feature tag' }}
      </x-dropdown-item>
    @endcan

    @can('tag.delete')
      <x-dropdown-item
        :action="route('admin.tags.delete', $hashtag->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this tag?"
        icon="fa-trash"
        variant="danger">
        Delete tag
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
