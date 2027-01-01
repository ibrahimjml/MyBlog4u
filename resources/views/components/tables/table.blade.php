@props([
  'id' => null,
  'headers' => [],
  'title' => 'Admin Table',
  'type' => 'table',
])

@php
  $type = in_array($type, ['table', 'stack', 'detailed'], true) ? $type : 'table';
@endphp

<div class="border-b border-slate-100 px-4 py-4">
  <h3 class="text-lg font-semibold text-slate-700">
    {{ $title }}
  </h3>
</div>

@if ($type === 'stack')
  <div class="grid grid-cols-1 gap-4 p-4 lg:grid-cols-3">
    {{ $slot }}
  </div>
@else
  <div class="w-full overflow-x-auto">
    <table id="{{ $id }}" class="min-w-max table-auto w-full">
      <thead class="text-left">
        <tr class="{{ $type === 'detailed' ? 'bg-slate-800 text-slate-200' : 'bg-slate-100 text-slate-500' }}">
          @foreach ($headers as $header)
            <th class="px-3 py-3 text-xs font-semibold uppercase tracking-wide">{{ $header }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody class="text-left {{ $type === 'detailed' ? 'divide-y divide-slate-200' : '' }}">
        {{ $slot }}
      </tbody>
    </table>
  </div>
@endif
