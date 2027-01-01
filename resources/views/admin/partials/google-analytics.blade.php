@php
  $period = $analyticsPeriod ?? \App\Enums\Dashboard\AnalyticsPeriod::THIS_MONTH;
  $periods = $analyticsPeriods ?? \App\Enums\Dashboard\AnalyticsPeriod::cases();
  $siteAnalytics = $site_analytics ?? ['visitors' => 0, 'page_views' => 0, 'bounce_rate' => 0];
@endphp

<div class="mx-auto mt-8 w-[95%]">
  <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-6">
    {{-- header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
      <div>
        <p class="m-0 text-xl font-medium text-gray-900">Site analytics</p>
        <p class="mt-1 text-sm text-gray-500">
          {{ $period->rangeLabel() }} · All traffic sources
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <form method="GET" action="{{ route('admin.panel') }}">
          @if(request('year'))
            <input type="hidden" name="year" value="{{ request('year') }}">
          @endif
          <label for="analytics_period" class="sr-only">Analytics period</label>
          <select id="analytics_period" name="analytics_period" onchange="this.form.submit()"
            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:outline-none sm:w-auto">
            @foreach($periods as $option)
              <option value="{{ $option->value }}" @selected($period->value === $option->value)>
                {{ $option->label() }}
              </option>
            @endforeach
          </select>
        </form>
        <span class="whitespace-nowrap rounded-md bg-blue-50 px-3 py-1 text-xs text-blue-700">
          Google Analytics
        </span>
      </div>
    </div>

    {{-- map --}}
    <div id="visitors-map" class="h-[320px] sm:h-[400px] md:h-[480px]"
      data-countries="{{ json_encode($visitors_by_country ?? []) }}"></div>

    <div class="mt-6 border-t border-gray-100 pt-4">
      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
        {{-- Visitors --}}
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 sm:p-5">
          <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md text-white"
              style="background-color: #3cf461;">
              <i class="fas fa-users"></i>
            </span>
            <span class="text-xs font-bold tracking-wide sm:text-sm sm:tracking-[0.2em]">Visitors</span>
          </div>

          <p class="text-2xl font-semibold text-gray-900 sm:text-3xl" data-countup="{{ $siteAnalytics['visitors'] }}">
            {{ number_format($siteAnalytics['visitors']) }}
          </p>

          <p class="mt-1 text-xs text-gray-400">unique users</p>
        </div>

        {{-- Page views --}}
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 sm:p-5">
          <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md text-white"
              style="background-color: #9743e6;">
              <i class="fas fa-signal"></i>
            </span>
            <span class="text-xs font-bold tracking-wide sm:text-sm sm:tracking-[0.2em]">Page views</span>
          </div>

          <p class="text-2xl font-semibold text-gray-900 sm:text-3xl" data-countup="{{ $siteAnalytics['page_views'] }}">
            {{ number_format($siteAnalytics['page_views']) }}
          </p>

          <p class="mt-1 text-xs text-gray-400">total impressions</p>
        </div>

        {{-- Bounce rate --}}
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 sm:p-5">
          <div class="mb-2 flex items-center gap-2 text-sm text-gray-500">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md text-white"
              style="background-color: #f59e0b;">
              <i class="fas fa-bolt"></i>
            </span>
            <span class="text-xs font-bold tracking-wide sm:text-sm sm:tracking-[0.2em]">Bounce rate</span>
          </div>

          <p class="text-2xl font-semibold text-gray-900 sm:text-3xl">
            <span data-countup="{{ $siteAnalytics['bounce_rate'] }}" data-countup-decimals="2">{{ $siteAnalytics['bounce_rate'] }}</span>
            <span class="text-lg font-normal">%</span>
          </p>

          <p class="mt-1 text-xs text-gray-400">single-page sessions</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="mx-auto grid w-[95%] grid-cols-1 gap-4 md:grid-cols-2">
  {{-- most visited pages --}}
  <div class="mt-8">
    <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-8">
      <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <p class="m-0 text-xl font-medium">Most visited pages</p>
          <p class="mb-0 mt-1 text-sm text-gray-500">{{ $period->label() }}</p>
        </div>
        <span class="w-fit whitespace-nowrap rounded-md bg-blue-50 px-3 py-1 text-xs text-blue-700">
          Google Analytics
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-gray-100">
              <th class="w-8 px-2 py-2 text-left font-medium text-gray-500 sm:px-3">#</th>
              <th class="px-2 py-2 text-left font-medium text-gray-500 sm:px-3">Page</th>
              <th class="px-2 py-2 text-right font-medium text-gray-500 sm:px-3">Views</th>
            </tr>
          </thead>
          <tbody>
            @forelse($most_visited_pages ?? [] as $i => $page)
              <tr class="border-b border-gray-50 transition-colors hover:bg-gray-50">
                <td class="px-2 py-3 text-gray-400 sm:px-3">{{ $i + 1 }}</td>
                <td class="px-2 py-3 sm:px-3">
                  <p class="m-0 font-medium text-gray-900">{{ $page['title'] }}</p>
                  <a href="https://{{ $page['url'] }}" target="_blank"
                    class="mt-0.5 block max-w-[180px] truncate text-xs text-blue-400 transition-colors hover:text-blue-600 sm:max-w-xs">
                    {{ $page['url'] }}
                  </a>
                </td>
                <td class="px-2 py-3 text-right font-medium text-gray-900 sm:px-3">
                  {{ number_format($page['page_views']) }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-3 py-6 text-center text-gray-400">No page data yet</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Top browsers --}}
  <div class="mt-8">
    <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-8">
      <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <p class="m-0 text-xl font-medium">Top Browsers</p>
          <p class="mb-0 mt-1 text-sm text-gray-500">{{ $period->label() }}</p>
        </div>
        <span class="w-fit whitespace-nowrap rounded-md bg-blue-50 px-3 py-1 text-xs text-blue-700">
          Google Analytics
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-gray-100">
              <th class="w-8 px-2 py-2 text-left font-medium text-gray-500 sm:px-3">#</th>
              <th class="px-2 py-2 text-left font-medium text-gray-500 sm:px-3">Browsers</th>
              <th class="px-2 py-2 text-right font-medium text-gray-500 sm:px-3">Views</th>
            </tr>
          </thead>
          <tbody>
            @forelse($top_browsers ?? [] as $browser)
              <tr class="border-b border-gray-50 transition-colors hover:bg-gray-50">
                <td class="px-2 py-3 text-gray-400 sm:px-3">{{ $loop->iteration }}</td>
                <td class="px-2 py-3 sm:px-3">
                  <p class="m-0 font-medium text-gray-900">{{ $browser['browser'] }}</p>
                </td>
                <td class="px-2 py-3 text-right font-medium text-gray-900 sm:px-3">
                  {{ number_format($browser['page_views']) }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-3 py-6 text-center text-gray-400">No browser data yet</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- Top referrers --}}
<div class="mx-auto mt-8 w-[95%]">
  <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-8">
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
      <div>
        <p class="m-0 text-xl font-medium">Top traffic sources</p>
        <p class="mb-0 mt-1 text-sm text-gray-500">{{ $period->label() }}</p>
      </div>
      <span class="w-fit whitespace-nowrap rounded-md bg-blue-50 px-3 py-1 text-xs text-blue-700">
        Google Analytics
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="border-b border-gray-100">
            <th class="w-8 px-2 py-2 text-left font-medium text-gray-500 sm:px-3">#</th>
            <th class="px-2 py-2 text-left font-medium text-gray-500 sm:px-3">Source</th>
            <th class="px-2 py-2 text-right font-medium text-gray-500 sm:px-3">Views</th>
          </tr>
        </thead>
        <tbody>
          @forelse($top_referrers ?? [] as $i => $ref)
            <tr class="border-b border-gray-50 transition-colors hover:bg-gray-50">
              <td class="px-2 py-3 text-gray-400 sm:px-3">{{ $i + 1 }}</td>
              <td class="px-2 py-3 font-medium capitalize text-gray-900 sm:px-3">
                {{ $ref['source'] === '(direct)' ? 'Direct' : $ref['source'] }}
              </td>
              <td class="px-2 py-3 text-right font-medium text-gray-900 sm:px-3">
                {{ number_format($ref['page_views']) }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-3 py-6 text-center text-gray-400">No referrer data yet</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
