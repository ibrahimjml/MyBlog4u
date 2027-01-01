@extends('layouts.admin')
@section('title', 'API Limits | Dashboard')
@section('content')

  <div class="pb-8">
    <x-admin-header linktext="Manage API Limits" route="admin.api-limits.index" :value="request('search')">
      <x-slot:filters>
        <div class="flex justify-end">
          @can('limit.create')
            <button type="button" id="createLimit" class="inline-flex items-center justify-center bg-slate-900 text-white py-2 px-5 rounded-xl text-sm font-bold capitalize cursor-pointer">
              create API Limit
            </button>
          @endcan
        </div>
      </x-slot:filters>
    </x-admin-header>
  <div class="px-4 mt-6">
   <div class="bg-white shadow rounded-xl overflow-hidden max-w-7xl mx-4">
    <x-tables.table id="tableApiLimits" :headers="['#','Route Target','Method','Limits','Description','Status','Actions']" title="API Limits Table" >
    @forelse($limits as $limit)
           <tr>       
      <td class="p-2">{{ ($limits->currentPage() - 1) * $limits->perPage() + $loop->iteration }}</td>
      <td class="p-2">
        <span class=" py-1 px-3 text-blueGray-500  text-sm rounded-md bg-blueGray-200 bg-opacity-70 font-semibold w-fit">
       {{ $limit?->route_name }}
        </span>
      </td>
      <td class="p-2">
        <span class=" px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 font-semibold w-fit">
       {{ $limit?->method->label() }}
        </span>
      </td>
      <td class="p-2">
        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
          {{ $limit?->max_attempts }} attempts / {{ $limit?->time_window }} minutes
        </span>
      </td>
      <td class="p-2">{{ $limit?->description }}</td>
      <td>
        <i
        @class([
            "fas fa-circle  mr-2 text-xs",
            'text-green-600' => $limit->status === \App\Enums\ApiLimits\ApiLimitStatus::ACTIVE,
            'text-red-600' => $limit->status === \App\Enums\ApiLimits\ApiLimitStatus::DISABLED,
      ])></i>
        {{ $limit->status?->label() }}
      </td>
          <td class="p-2">
        @include('admin.api_limits.partials.actions', ['limit' => $limit])
      </td>
           </tr>
      @empty
      <tr>
      <td colspan="7" class="p-4 text-center font-bold text-blueGray-500">No ads found.</td>
      </tr>
    @endforelse
    </x-tables.table>
   </div>
  </div>
  </div>
  <!-- create new limit model -->
  @include('admin.api_limits.partials.create')
  <!-- edit limit model -->
  @include('admin.api_limits.partials.edit')
  
  @push('scripts')
  <script>
    const createLimitButton = document.getElementById('createLimit');
    const closeModelButton = document.getElementById('closeModel');
    const menu = document.getElementById("LimitModel");

      if (createLimitButton && closeModelButton && menu) {
        createLimitButton.addEventListener('click', () => {
          if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
          }
        });

        closeModelButton.addEventListener('click', () => {
          if (menu.classList.contains('fixed')) {
            menu.classList.add('hidden');
          }
        });
      }
  </script>
  @endpush
@endsection    