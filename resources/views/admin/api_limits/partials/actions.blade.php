@php /** @var \App\Models\ApiRateLimit $limit */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('limit.update')
      <x-dropdown-item
        class="limitEdit"
        data-update-url="{{ route('admin.api-limits.update', $limit) }}"
        data-api-limits="{{ json_encode($limitPayloads[$limit->id] ?? []) }}"
        icon="fa-pen"
        variant="info">
        Edit limit
      </x-dropdown-item>
      <x-dropdown-item
        :action="route('admin.api-limits.toggle.status', $limit->id)"
        method="PATCH"
        confirm="Toggle limit status?"
        icon="fa-power-off"
        variant="warning">
        Toggle status
      </x-dropdown-item>
    @endcan

    @can('limit.delete')
      <x-dropdown-item
        :action="route('admin.api-limits.destroy', $limit->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this API limit?"
        icon="fa-trash"
        variant="danger">
        Delete limit
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
