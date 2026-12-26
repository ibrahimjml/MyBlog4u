@extends('admin.partials.layout')

@section('content')
  <div class="relative md:ml-64 bg-blueGray-50">
    <nav
      class="absolute top-0 left-0 w-full z-10 bg-transparent md:flex-row md:flex-nowrap md:justify-start flex items-center p-4">
      <div class="w-full mx-autp items-center flex justify-between md:flex-nowrap flex-wrap md:px-10 px-4">
        <p class="text-white text-sm uppercase hidden lg:inline-block font-semibold">Dashboard</p>
        <form class="md:flex hidden flex-row flex-wrap items-center lg:ml-auto mr-3">
          <div class="relative flex w-full flex-wrap items-stretch">
          <!-- search form -->
            <x-search-button />
          </div>
        </form>
        <ul class="flex-col md:flex-row list-none items-center hidden md:flex">
          <a class="text-blueGray-500 block" href="{{route('profile.home', auth()->user()->username)}}">
            <div class="items-center flex">
              <div
                class="w-10 h-10 text-sm  inline-flex items-center justify-center "><img
                  alt="..." class="w-full rounded-full object-cover border-none shadow-lg"
                  src="{{auth()->user()->avatar_url}}" /></div>
            </div>
          </a>

    </nav>
    <!-- Header -->
    <div class="relative bg-slate-400 md:pt-32 pb-32 pt-12">
      <!-- Card stats -->
      @include('admin.partials.card-stats')
  
    </div>

{{-- chart container --}}
<div class="relative bg-white border w-[95%] mx-auto border-gray-200 rounded-xl p-6 -mt-24">
      {{-- filter by year --}}
  <div class="flex justify-end mt-8 mr-3">
        <form method="GET" action="{{ route('admin.panel') }}" class="mb-4">
          <label for="year" class="font-bold text-black">Filter By Year:</label>
          <select name="year" id="year" onchange="this.form.submit()"
            class="p-2 pl-3 pr-8 border rounded-md appearance-none bg-white text-gray-700">>
            @for ($i = now()->year; $i >= 2020; $i--)
              <option value="{{ $i }}" {{ request('year', now()->year) == $i ? 'selected' : '' }}>
                {{ $i }}
              </option>
            @endfor
          </select>
        </form>
      </div>
  <div class="flex flex-col md:flex-row gap-4 ">
    <div id="container1"
      class="rounded-lg w-full md:w-1/2 border border-gray-200"
      data-categories="{{ json_encode(array_keys($data['registeredusers'])) }}"
      data-values="{{ json_encode(array_values($data['registeredusers'])) }}"
      data-year="{{ request('year', now()->year) }}"></div>
    <div id="container2"
      class="rounded-lg w-full md:w-1/2 border border-gray-200"
      data-categories="{{ json_encode(array_keys($data['numberofposts'])) }}"
      data-values="{{ json_encode(array_values($data['numberofposts'])) }}"
      data-year="{{ request('year', now()->year) }}"></div>
  </div>

</div>

{{-- Site Analytics --}}
  @if(config('analytics.analytics_enabled'))
@include('admin.partials.google-analytics')
@endif

@endsection
