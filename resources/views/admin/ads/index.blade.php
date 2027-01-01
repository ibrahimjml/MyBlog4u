@extends('layouts.admin')
@section('title', 'Ads Page | Dashboard')
@section('content')

  <div class="pb-8">
    <x-admin-header linktext="Manage Ads" route="admin.ads.index" :value="request('search')">
      <x-slot:filters>
        <div class="flex justify-end">
          @can('ad.create')
            <button type="button" id="createAd" class="inline-flex items-center justify-center bg-slate-900 text-white py-2 px-5 rounded-xl text-sm font-bold capitalize">
              create Ad
            </button>
          @endcan
        </div>
      </x-slot:filters>
    </x-admin-header>
  <div class="px-4 mt-6">
 <div class="bg-white shadow rounded-xl overflow-hidden max-w-7xl mx-4">
    <x-tables.table id="tableads" :headers="['#','Ad name','Type','Position','Dimension','Status','Actions']" title="Ads Table" >
    @forelse($ads as $ad)
    @php
      $adType = \App\Enums\Adplacements\AdType::tryFrom($ad->getRawOriginal('ad_type') ?? '');
      $adPosition = \App\Enums\Adplacements\AdPosition::tryFrom($ad->getRawOriginal('ad_position') ?? '');
      $adStatus = \App\Enums\Adplacements\AdStatus::tryFrom($ad->getRawOriginal('status') ?? '');
    @endphp
    <tr>
      <td class="p-2">{{ ($ads->currentPage() - 1) * $ads->perPage() + $loop->iteration }}</td>
      <td class="p-2">
        <span class=" py-1 px-3 text-blueGray-500  text-sm rounded-md bg-blueGray-200 bg-opacity-70 font-semibold w-fit">
          {{ $ad->ad_name }}
        </span>
      </td>
      <td class="p-2">
        <span class=" py-1 px-3 text-blueGray-500  text-sm rounded-md bg-blueGray-200 bg-opacity-70 font-semibold w-fit">
          @if ($adType?->value === \App\Enums\Adplacements\AdType::CUSTOM_BANNER->value)
          <i class="fas fa-image text-orange-400 mr-2"></i>
          @else   
          <i class="fas fa-code text-blue-400 mr-2"></i>
          @endif
          {{ $adType?->label() }}
        </span>
      </td>
      <td class="p-2">
        <span class=" py-1 px-3 text-blueGray-500  text-sm rounded-md bg-blueGray-200 bg-opacity-70 font-semibold w-fit">
          {{ $adPosition?->label() }}
        </span>
      </td>
      <td class="p-2">
        <span class="py-1 px-3 text-blueGray-500  text-sm rounded-md bg-blueGray-200 bg-opacity-70 font-semibold w-fit">
          {{ $ad->ad_dimension ?? 'N/A' }}
        </span>
      </td>
      <td>
        <i
        @class([
            "fas fa-circle  mr-2 text-xs",
            'text-green-600' => $adStatus?->value === \App\Enums\Adplacements\AdStatus::ACTIVE->value,
            'text-red-600' => $adStatus?->value === \App\Enums\Adplacements\AdStatus::DISABLED->value,
      ])></i>
        {{ $adStatus?->label() ?? 'Invalid status' }}
      </td>
      <td class="p-2">
        @include('admin.ads.partials.actions', ['ad' => $ad])
      </td>
    </tr>
      @empty
      <tr>
      <td colspan="7" class="p-4 text-center font-bold text-blueGray-500">No ads found.</td>
      </tr>
    @endforelse
    </x-tables.table>
    <div class="p-4">
      {{ $ads->links() }}
    </div>
 </div>
    </div>  
  {{-- create ad model --}}
  @include('admin.ads.partials.create')
  {{-- edit ad model --}}
  @include('admin.ads.partials.edit')
    @push('scripts')
    <script>
      const showMenuAd = document.getElementById('createAd');
      const closeMenuAd = document.getElementById('closeModel');
      const menu = document.getElementById("AdModel");

      if (showMenuAd && closeMenuAd && menu) {
        showMenuAd.addEventListener('click', () => {
          if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
          }
        });

        closeMenuAd.addEventListener('click', () => {
          if (menu.classList.contains('fixed')) {
            menu.classList.add('hidden');
          }
        });
      }
      </script>
     @endpush
@endsection
