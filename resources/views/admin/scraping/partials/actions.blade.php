@php /** @var \App\Models\Scraping\ScrapingSource $source */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @can('scrap.source.crawl')
      <x-dropdown-item
        :action="route('admin.scraping.sources.run', $source)"
        icon="fa-play"
        variant="success">
        Run crawl
      </x-dropdown-item>
    @endcan

    @can('scrap.source.update')
      <x-dropdown-item
        class="edit-btn"
        data-update-route="{{ route('admin.scraping.sources.update', $source) }}"
        data-sources="{{ json_encode($sourcePayload[$source->id] ?? []) }}"
        icon="fa-pen"
        variant="info">
        Edit source
      </x-dropdown-item>
    @endcan

    @can('scrap.source.delete')
      <x-dropdown-item
        class="delete-btn"
        data-delete-route="{{ route('admin.scraping.sources.destroy', $source) }}"
        data-source-name="{{ $source->name }}"
        icon="fa-trash"
        variant="danger">
        Delete source
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>
