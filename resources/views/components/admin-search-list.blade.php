<div id="admin-search-container" data-admin-search
  class="hidden fixed inset-0 z-[70] flex items-start justify-center bg-slate-900/50 p-4 opacity-0 backdrop-blur-sm transition-opacity duration-300 ease-out sm:p-6 md:p-8">
  <div data-admin-search-panel
    class="w-full max-w-2xl origin-top scale-95 overflow-hidden rounded-3xl border border-slate-200 bg-white text-slate-800 opacity-0 shadow-2xl transition-all duration-300 ease-out"
    role="dialog" aria-modal="true" aria-label="Admin search">
    <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50 px-4 py-3">
      <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-700 text-sm text-white">
        <i class="fas fa-search" aria-hidden="true"></i>
      </div>
      <form id="admin-search-form" class="min-w-0 flex-1" autocomplete="off">
        <label for="admin-search-input" class="sr-only">Search admin actions</label>
        <input id="admin-search-input" type="search" placeholder="Search admin actions..."
          class="w-full rounded-lg border-0 bg-transparent px-2 py-2.5 text-sm text-slate-800 placeholder:text-xs placeholder:text-slate-400 focus:outline-none" />
      </form>
      <button type="button" data-admin-search-close
        class="shrink-0 rounded-full border border-slate-200 bg-white px-2.5 py-1 font-mono text-[11px] text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-700">
        Esc
      </button>
    </div>

    <div class="max-h-[72vh] space-y-2 overflow-y-auto p-2 sm:p-3">
      @foreach($groups as $group)
        @php
          $items = collect($group['items'])->reject(fn ($item) => ($item['method'] ?? 'GET') === 'POST');
        @endphp
        @if($items->isNotEmpty())
          <div data-admin-group class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-1">
            <div class="px-2 py-1.5 font-mono text-[11px] uppercase tracking-widest text-slate-400">
              {{ $group['title'] }}
            </div>
            <div role="group" aria-label="{{ $group['title'] }}" class="space-y-0.5">
              @foreach($items as $item)
                @if(!empty($item['children']))
                  <div data-admin-item data-admin-label="{{ strtolower($item['label']) }}" class="rounded-xl">
                    <div class="flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-semibold text-slate-700">
                      <i class="{{ $item['icon'] }} w-4 text-center text-xs text-slate-400" aria-hidden="true"></i>
                      {{ $item['label'] }}
                    </div>
                    <div data-admin-subitems class="ml-5 space-y-0.5 border-l border-slate-200 pl-2">
                      @foreach($item['children'] as $child)
                        <a href="{{ $child['url'] }}" data-admin-subitem
                          data-admin-label="{{ strtolower($child['label']) }}"
                          class="search-list-item {{ $child['active'] ? 'bg-blue-50 font-semibold text-blue-600' : 'text-slate-600' }}">
                          <i class="{{ $child['icon'] ?? 'fas fa-circle' }} w-4 text-center text-[10px]" aria-hidden="true"></i>
                          <span class="flex-1 truncate">{{ $child['label'] }}</span>
                          @if($child['active'])
                            <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                          @endif
                        </a>
                      @endforeach
                    </div>
                  </div>
                @else
                  <a href="{{ $item['url'] }}" data-admin-item
                    data-admin-label="{{ strtolower($item['label']) }}"
                    class="search-list-item {{ $item['active'] ? 'bg-blue-50 font-semibold text-blue-600' : '' }}">
                    <i class="{{ $item['icon'] }} w-4 text-center text-xs" aria-hidden="true"></i>
                    <span class="flex-1 truncate">{{ $item['label'] }}</span>
                    @if($item['active'])
                      <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                    @endif
                  </a>
                @endif
              @endforeach
            </div>
          </div>
        @endif
      @endforeach

      <div id="admin-search-empty" class="hidden px-3 py-8 text-center text-sm text-slate-400">
        No actions found.
      </div>
    </div>
  </div>
</div>
