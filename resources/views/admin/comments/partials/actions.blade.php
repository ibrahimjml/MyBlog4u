@php /** @var \App\Models\Comment $comment */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @if ($comment->post)
      <x-dropdown-item :href="route('single.post', $comment->post->slug)" icon="fa-eye">
        View post
      </x-dropdown-item>
    @endif

    @can('comment.delete')
      <x-dropdown-item
        :action="route('admin.comments.destroy', $comment->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this comment?"
        icon="fa-trash"
        variant="danger">
        Delete comment
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
