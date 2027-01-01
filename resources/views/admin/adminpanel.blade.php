@extends('layouts.admin')

@section('content')
  <div class="relative bg-blueGray-50 pb-10">
    <div class="bg-slate-400 pt-6">
      <nav class="mx-auto flex flex-col gap-4 px-4 md:flex-row md:items-center md:justify-between md:px-10">
        <p class="hidden text-sm font-semibold uppercase text-white lg:inline-block">Dashboard</p>
        <form class="hidden flex-row flex-wrap items-center md:flex lg:ml-auto">
          <div class="relative flex w-full flex-wrap items-stretch">
            <x-search-button />
          </div>
        </form>
        <ul class="hidden list-none flex-row items-center md:flex">
          <li>
            <a class="block text-blueGray-500" href="{{route('profile.home', auth()->user()->username)}}">
              <div class="flex items-center">
                <div class="inline-flex h-10 w-10 items-center justify-center">
                  <img alt="{{ auth()->user()->name }}" class="w-full rounded-full border-none object-cover shadow-lg"
                    src="{{auth()->user()->avatar_url}}" />
                </div>
              </div>
            </a>
          </li>
        </ul>
      </nav>

      <div class="mt-4 pb-8">
        @include('admin.partials.card-stats') <!-- Card Sats -->
      </div>
    </div>
    
    <div class="mx-auto mt-8 grid w-[95%] grid-cols-1 gap-4 lg:grid-cols-2">
      @include('admin.partials.recent-posts')   <!-- Recent Posts -->
      @include('admin.partials.recent-reports') <!-- Recent Reports -->
    </div>

    @include('admin.partials.charts') <!-- Charts -->

    @if(config('analytics.analytics_enabled'))
      @include('admin.partials.google-analytics') <!-- GA4 Analytics -->
    @endif

  </div>
@endsection
