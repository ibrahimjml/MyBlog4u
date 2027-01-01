@props(['cards' => []])

@if (! empty($cards))
  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
    @foreach ($cards as $card)
      @php
        $tag = ! empty($card['url']) ? 'a' : 'div';
        $color = match ($card['color'] ?? null) {
          'bg-amber-500' => 'bg-amber-500',
          'bg-green-600' => 'bg-green-600',
          'bg-slate-500' => 'bg-slate-500',
          'bg-red-600' => 'bg-red-600',
          'bg-violet-600' => 'bg-violet-600',
          'bg-blue-600' => 'bg-blue-600',
          'bg-emerald-600' => 'bg-emerald-600',
          'bg-orange-500' => 'bg-orange-500',
          'bg-rose-600' => 'bg-rose-600',
          'bg-yellow-500' => 'bg-yellow-500',
          'bg-red-500' => 'bg-red-500',
          'bg-gray-500' => 'bg-gray-500',
          default => 'bg-slate-600',
        };
      @endphp
      <{{ $tag }}
        @if ($tag === 'a') href="{{ $card['url'] }}" @endif
        class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition {{ $tag === 'a' ? 'hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md' : '' }}">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-white shadow-sm {{ $color }}">
          <i class="{{ $card['icon'] ?? 'fas fa-chart-bar' }}"></i>
        </span>
        <span class="min-w-0">
          <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">
            {{ $card['label'] }}
          </span>
          <span class="mt-0.5 block text-2xl font-bold leading-tight text-slate-800">
            {{ $card['value'] }}
          </span>
          @if (! empty($card['meta']))
            <span class="mt-0.5 block truncate text-[11px] font-medium text-amber-600">
              {{ $card['meta'] }}
            </span>
          @endif
        </span>
      </{{ $tag }}>
    @endforeach
  </div>
@endif
