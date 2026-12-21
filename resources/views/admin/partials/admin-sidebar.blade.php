@use('App\Helpers\AdminMenuHelper')
@php( $menuGroups = AdminMenuHelper::getMenuGroups() )
  
@foreach($menuGroups as $group)
  <!-- Divider -->
  <hr class="my-4 md:min-w-full" />
  <h6 class="md:min-w-full text-blueGray-500 text-xs capitalize font-bold block pt-1 pb-4 no-underline">
    {{ $group['title'] }}
  </h6>
  <ul class="md:flex-col md:min-w-full flex flex-col list-none">
    @foreach($group['items'] as $item)
      <li class="items-center">
        @if(($item['method'] ?? 'GET') === 'POST')
          <form id="{{ $item['form_id'] ?? 'admin-menu-logout' }}" action="{{ $item['url'] }}" method="post">@csrf</form>
          <button form="{{ $item['form_id'] ?? 'admin-menu-logout' }}" type="submit"
            class="text-sm capitalize py-3 font-bold block {{ $item['active'] ? 'text-blue-500 hover:text-blue-600' : 'text-blueGray-700 hover:text-blueGray-500' }}">
            <i class="{{ $item['icon'] }} mr-2 text-sm opacity-75"></i>
            {{ $item['label'] }}
          </button>
        @elseif(!empty($item['children']))
          <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
            class="text-blueGray-700 py-3 hover:text-blueGray-500 text-sm capitalize font-bold rounded-lg inline-flex gap-1 items-center">
            <i class="{{ $item['icon'] }} mr-3 text-sm opacity-75"></i>
            {{ $item['label'] }}
            <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 10 6">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 4 4 4-4" />
            </svg>
          </button>

          <!-- Dropdown -->
          <div id="dropdown"
            class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 border-2 border-gray-500">
            <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
              @foreach($item['children'] as $child)
                <li>
                  <a href="{{ $child['url'] }}"
                    class="block px-4 py-2 hover:bg-gray-100 {{ $child['active'] ? 'text-blue-500' : 'text-gray-700' }}">
                    {{ $child['label'] }}
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @else
          <a href="{{ $item['url'] }}"
            class="text-sm capitalize py-3 font-bold block {{ $item['active'] ? 'text-blue-500 hover:text-blue-600' : 'text-blueGray-700 hover:text-blueGray-500' }}">
            @isset($item['badge'])
              <span class="text-sm relative">
                <i class="{{ $item['icon'] }}"></i>
                <small
                  class="absolute top-[-6px] left-2 h-4 w-4 bg-blue-500 text-white flex justify-center items-center rounded-full p-1 text-xs">
                  {{ $item['badge'] }}
                </small>
                <p class="ml-3 inline-block">{{ $item['label'] }}</p>
              </span>
            @else
              <i class="{{ $item['icon'] }} mr-2 text-sm opacity-75"></i>
              {{ $item['label'] }}
            @endisset
          </a>
        @endif
      </li>
    @endforeach
  </ul>
@endforeach
