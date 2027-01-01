@php /** @var \App\Models\Post $post */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    <x-dropdown-item :href="route('single.post', $post->slug)" icon="fa-eye">
      View post
    </x-dropdown-item>

    @can('updateAny', $post)
      <x-dropdown-item
        class="edit-btn"
        data-id="{{ $post->id }}"
        data-slug="{{ $post->slug }}"
        data-status="{{ $post->status->value }}"
        data-scheduled-at="{{ $post->scheduled_at?->format('Y-m-d\TH:i') }}"
        data-scheduled-utc="{{ $post->scheduled_at?->toIso8601String() }}"
        icon="fa-pen"
        variant="info">
        Change status
      </x-dropdown-item>
    @endcan

    @can('feature', $post)
      <x-dropdown-item
        :action="route('admin.posts.featured.toggle', $post->id)"
        method="PUT"
        confirm="Toggle featured status?"
        :icon="$post->is_featured ? 'fa-star' : 'fa-star'"
        variant="warning">
        {{ $post->is_featured ? 'Unfeature post' : 'Feature post' }}
      </x-dropdown-item>
    @endcan

    @can('deleteAny', $post)
      <x-dropdown-item
        :action="route('delete.post', $post->slug)"
        method="DELETE"
        confirm="Are you sure you want to delete this post?"
        icon="fa-trash"
        variant="danger">
        Delete post
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
