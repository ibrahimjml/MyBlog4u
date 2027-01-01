    <div class="relative mx-auto mt-6 w-[95%] rounded-xl border border-gray-200 bg-white p-4 sm:p-6">
      {{-- filter by year --}}
      <div class="mb-4 flex justify-end">
        <form method="GET" action="{{ route('admin.panel') }}" class="flex items-center gap-2">
          @if(request('analytics_period'))
            <input type="hidden" name="analytics_period" value="{{ request('analytics_period') }}">
          @endif
          <label for="year" class="text-sm font-bold text-black">Filter By Year:</label>
          <select name="year" id="year" onchange="this.form.submit()"
            class="rounded-md border bg-white p-2 pl-3 pr-8 text-gray-700">
            @for ($i = now()->year; $i >= 2020; $i--)
              <option value="{{ $i }}" {{ request('year', now()->year) == $i ? 'selected' : '' }}>
                {{ $i }}
              </option>
            @endfor
          </select>
        </form>
      </div>
      <div class="flex flex-col gap-4 md:flex-row">
        <div id="container1" class="w-full rounded-lg border border-gray-200 md:w-1/2"
          data-categories="{{ json_encode(array_keys($data['registeredusers'])) }}"
          data-values="{{ json_encode(array_values($data['registeredusers'])) }}"
          data-year="{{ request('year', now()->year) }}"></div>
        <div id="container2" class="w-full rounded-lg border border-gray-200 md:w-1/2"
          data-categories="{{ json_encode(array_keys($data['numberofposts'])) }}"
          data-values="{{ json_encode(array_values($data['numberofposts'])) }}"
          data-year="{{ request('year', now()->year) }}"></div>
      </div>
    </div>