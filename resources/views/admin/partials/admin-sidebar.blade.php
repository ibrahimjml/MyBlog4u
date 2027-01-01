@use('App\Helpers\AdminMenuHelper')
@php($menuGroups = AdminMenuHelper::getMenuGroups())

<div class="space-y-5">
  @foreach($menuGroups as $group)
    <div>
      <p class="mb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-blueGray-400">
        {{ $group['title'] }}
      </p>
      <ul class="space-y-0.5">
        @foreach($group['items'] as $item)
          <li>
            @if(($item['method'] ?? 'GET') === 'POST')
              <form action="{{ $item['url'] }}" method="post">
                @csrf
                <button type="submit"
                  class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-semibold capitalize transition-colors {{ $item['active'] ? 'bg-blue-50 text-blue-600' : 'text-blueGray-700 hover:bg-blueGray-50 hover:text-blueGray-500' }}">
                  <i class="{{ $item['icon'] }} w-4 text-center text-xs opacity-75"></i>
                  {{ $item['label'] }}
                </button>
              </form>
            @elseif(!empty($item['children']))
              <div data-sidebar-group>
                <button type="button" data-sidebar-toggle aria-expanded="{{ $item['active'] ? 'true' : 'false' }}"
                  class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm font-semibold capitalize transition-colors {{ $item['active'] ? 'bg-blue-50 text-blue-600' : 'text-blueGray-700 hover:bg-blueGray-50 hover:text-blueGray-500' }}">
                  <span class="flex items-center gap-2">
                    <i class="{{ $item['icon'] }} w-4 text-center text-xs opacity-75"></i>
                    {{ $item['label'] }}
                  </span>
                  <i data-sidebar-chevron
                    class="fas fa-chevron-down text-[10px] transition-transform duration-200 {{ $item['active'] ? 'rotate-180' : '' }}"></i>
                </button>
                <ul data-sidebar-submenu
                  class="{{ $item['active'] ? '' : 'hidden' }} ml-3 mt-1 space-y-0.5 border-l border-blueGray-200 pl-3">
                  @foreach($item['children'] as $child)
                    <li>
                      <a href="{{ $child['url'] }}"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm capitalize transition-colors {{ $child['active'] ? 'bg-blue-50 font-semibold text-blue-600' : 'text-blueGray-600 hover:bg-blueGray-50 hover:text-blueGray-500' }}">
                        <i class="{{ $child['icon'] ?? 'fas fa-circle' }} w-4 text-center text-[10px] opacity-75"></i>
                        {{ $child['label'] }}
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @else
              <a href="{{ $item['url'] }}"
                class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold capitalize transition-colors {{ $item['active'] ? 'bg-blue-50 text-blue-600' : 'text-blueGray-700 hover:bg-blueGray-50 hover:text-blueGray-500' }}">
                @isset($item['badge'])
                  <span class="relative inline-flex">
                    <i class="{{ $item['icon'] }} w-4 text-center text-xs opacity-75"></i>
                    @if($item['badge'] > 0)
                      <span
                        class="absolute -right-3 -top-2 min-w-4 rounded-full bg-blue-500 px-1 text-center text-[10px] font-bold leading-4 text-white">
                        {{ $item['badge'] > 99 ? '99+' : $item['badge'] }}
                      </span>
                    @endif
                  </span>
                  {{ $item['label'] }}
                @else
                  <i class="{{ $item['icon'] }} w-4 text-center text-xs opacity-75"></i>
                  {{ $item['label'] }}
                @endisset
              </a>
            @endif
          </li>
        @endforeach
      </ul>
    </div>
  @endforeach
</div>
