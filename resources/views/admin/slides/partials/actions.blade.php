@php /** @var \App\Models\Slide $slide */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('slide.update')
      <x-dropdown-item
        class="slideEdit"
        data-slide="{{ json_encode([
          'id' => $slide->id,
          'image' => $slide->image,
          'title' => $slide->title,
          'description' => $slide->description,
          'link' => $slide->link,
          'status' => $slide->status,
        ]) }}"
        icon="fa-pen"
        variant="info">
        Edit slide
      </x-dropdown-item>
    @endcan

    @can('slide.delete')
      <x-dropdown-item
        :action="route('admin.slides.destroy', $slide->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this slide?"
        icon="fa-trash"
        variant="danger">
        Delete slide
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
