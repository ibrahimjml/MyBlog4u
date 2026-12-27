@php
  $statuses = collect(\App\Enums\ReportStatus::cases());
  $types = \App\Models\Report::typeOptions();
@endphp

<form action="{{ url()->current() }}" method="GET" class="flex flex-wrap items-end gap-3 rounded-xl bg-blueGray-200 p-3">
  @foreach (request()->except(['status', 'type', 'page']) as $key => $value)
    @if (!is_array($value))
      <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endif
  @endforeach

  <div>
    <label for="report-status-filter" class="text-sm text-white font-bold">Status :</label>
    <select id="report-status-filter" name="status"
      class="pl-3 pr-8 appearance-none font-bold cursor-pointer bg-white text-blueGray-500 border-0 text-sm rounded-lg p-2"
      onchange="this.form.submit()">
      <option value="" {{ empty(request('status')) ? 'selected' : '' }}>All</option>
      @foreach ($statuses as $status)
        <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
          {{ $status->label() }}
        </option>
      @endforeach
    </select>
  </div>

  <div>
    <label for="report-type-filter" class="text-sm text-white font-bold">Type :</label>
    <select id="report-type-filter" name="type"
      class="pl-3 pr-8 appearance-none font-bold cursor-pointer bg-white text-blueGray-500 border-0 text-sm rounded-lg p-2"
      onchange="this.form.submit()">
      <option value="" {{ empty(request('type')) ? 'selected' : '' }}>All</option>
      @foreach ($types as $value => $label)
        <option value="{{ $value }}" {{ request('type') === $value ? 'selected' : '' }}>
          {{ $label }}
        </option>
      @endforeach
    </select>
  </div>
</form>
