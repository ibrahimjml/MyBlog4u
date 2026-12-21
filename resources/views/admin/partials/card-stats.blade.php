@use('App\Helpers\AdminMenuHelper')
@php( $cards = AdminMenuHelper::getStats($stats))

<div class="px-4 md:px-10 mx-auto w-full">
  <div class="flex flex-wrap gap-2">
    @foreach($cards as $stat)
      <div class="flex-1 min-w-[170px] min-h-[85px] p-4 border-2 bg-white rounded-lg">
        <div class="flex items-center h-full">
          <div class="relative pr-4 flex-grow flex-1">
            <h5 class="text-blueGray-400 uppercase font-bold text-xs">
              {{ $stat['label'] }}
            </h5>
            <span class="font-semibold text-xl text-blueGray-700">
              {{ $stat['value'] }}
            </span>
          </div>
          <div class="relative w-auto pl-4 flex-initial">
            <div class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 shadow-lg rounded-full {{ $stat['color'] }}">
              <i class="{{ $stat['icon'] }}"></i>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
