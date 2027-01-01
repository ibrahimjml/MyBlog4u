@extends('layouts.admin')
@section('title', 'Custom Pages | Dashboard')
@section('content')

<div class="pb-8">
  <x-admin-header linktext="Manage Custom Pages" route="admin.custom-pages.index" :value="request('search')">
    <x-slot:filters>
      <div class="flex justify-end">
        @can('custompage.create')
          <a href="{{ route('admin.custom-pages.create') }}" class="inline-flex items-center justify-center bg-slate-900 text-white py-2 px-5 rounded-xl text-sm font-bold capitalize">
            create custom page
          </a>
        @endcan
      </div>
    </x-slot:filters>
  </x-admin-header>

  <div class="px-4">
    <div class="bg-white shadow rounded-xl overflow-hidden max-w-7xl">
      <x-tables.table id="tableCustomPages" :headers="['#', 'Title', 'Slug', 'Status', 'Footer', 'Updated', 'Actions']" title="Custom Pages Table" >
      @forelse($pages as $page)
      <tr>
        <td class="p-2">{{ ($pages->currentPage() - 1) * $pages->perPage() + $loop->iteration }}</td>
        <td class="p-2">{{ $page->title }}</td>
        <td class="p-2">{{ $page->slug }}</td>
        <td class="p-2">
          <i @class([
              "fas fa-circle mr-2 text-xs",
              'text-green-600' => $page->is_active === \App\Enums\CustomPageStatus::ACTIVE,
              'text-red-600' => $page->is_active === \App\Enums\CustomPageStatus::INACTIVE,
          ])></i>
          {{ $page->is_active->label() }}
        </td>
        <td class="p-2">{{ $page->show_in_footer ? 'Yes' : 'No' }}</td>
        <td class="p-2">{{ $page->updated_at->diffForHumans() }}</td>
        <td class="p-2">
          @include('admin.custompages.partials.actions', ['page' => $page])
        </td>
      </tr>
      @empty
      <tr>
      <td colspan="7" class="p-4 text-center font-bold text-blueGray-500">No custom pages found.</td>
      </tr>
      @endforelse
      </x-tables.table>
      <div class="px-4 py-3">
        {!! $pages->links() !!}
      </div>
    </div>
  </div>
</div> 
@endsection
