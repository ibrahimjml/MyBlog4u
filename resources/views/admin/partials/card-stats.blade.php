@use('App\Helpers\AdminMenuHelper')
@php
  $cards = AdminMenuHelper::getStats($stats);
@endphp

<div class="px-4 md:px-10 mx-auto w-full">
  <div class="flex flex-wrap gap-2">
    @foreach($cards as $stat)
      @php
        $tag = ! is_null($stat['action']) ? 'a' : 'div';
      @endphp
      <{{$tag}} @if($tag === 'a') href="{{ $stat['action'] }}" @endif
        class="group flex-1 min-w-[170px] min-h-[85px] p-4 border-2 bg-white rounded-lg transition duration-150 {{ $tag === 'a' ? 'hover:-translate-y-0.5 hover:border-blueGray-300 hover:shadow-md' : '' }}">
        <div class="flex items-center h-full">
          <div class="relative pr-4 flex-grow flex-1">
            <h5 class="text-blueGray-400 capitalize font-bold text-xs">
              {{ $stat['label'] }}
            </h5>
            <span class="mt-0.5 block text-2xl font-bold leading-tight text-slate-800" data-countup="{{ $stat['value'] }}">
              {{ $stat['value'] }}
            </span>
           
          </div>
          <div class="relative w-auto pl-4 flex-initial">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-white shadow-sm {{ $stat['color'] }}">
                 <i class="{{ $stat['icon'] ?? 'fas fa-chart-bar' }}"></i>
              </span>
          </div>
        </div>
         @if($stat['meta'])
              <small class="mb-6 flex items-center gap-1 text-xs font-medium {{ ($stat['meta']['tone'] ?? 'amber') === 'amber' ? 'text-amber-600' : 'text-blueGray-500' }}">
                <i class="fas fa-info-circle text-xs"></i>
                <b data-countup="{{ $stat['meta']['value'] }}">{{ $stat['meta']['value'] }}</b>
                {{ $stat['meta']['label'] }}
              </small>
            @endif
      </{{$tag}}>
    @endforeach
  </div>
</div>
