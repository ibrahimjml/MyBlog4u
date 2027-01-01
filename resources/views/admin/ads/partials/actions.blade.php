@php /** @var \App\Models\AdPlacement $ad */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('ad.update')
      <x-dropdown-item
        class="adEdit"
        data-update-url="{{ route('admin.ads.update', $ad) }}"
        data-ads="{{ json_encode($adPayloads[$ad->id] ?? []) }}"
        icon="fa-pen"
        variant="info">
        Edit ad
      </x-dropdown-item>
      <x-dropdown-item
        :action="route('admin.ads.toggle.status', $ad->id)"
        method="PATCH"
        confirm="Toggle ad status?"
        icon="fa-power-off"
        variant="warning">
        Toggle status
      </x-dropdown-item>
    @endcan

    @can('ad.delete')
      <x-dropdown-item
        :action="route('admin.ads.destroy', $ad->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this ad?"
        icon="fa-trash"
        variant="danger">
        Delete ad
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
