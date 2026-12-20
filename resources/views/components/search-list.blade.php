<div id="search-list-container"
  data-suggestions-url="{{ route('search.suggestions') }}"
  data-log-url="{{ route('search.log') }}"
  data-clear-url="{{ route('search.history.clear') }}"
  data-authenticated="{{ auth()->check() ? '1' : '0' }}"
  class="hidden fixed inset-0 z-[60] flex items-start justify-center bg-foreground/50 p-4 opacity-0 backdrop-blur-sm transition-opacity duration-300 ease-out sm:p-6 md:p-8">
  <div data-search-panel data-slot="command-list"
    class="w-full max-w-2xl origin-top scale-95 overflow-hidden rounded-3xl border border-border bg-card text-card-foreground opacity-0 shadow-2xl transition-all duration-300 ease-out"
    role="listbox" tabindex="-1" aria-label="Suggestions">
    <div class="flex items-center gap-3 border-b border-border bg-secondary/60 px-4 py-3">
      <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-sm text-primary-foreground">
        <i class="fas fa-search" aria-hidden="true"></i>
      </div>
      <div class="flex-1">
        <form action="{{ route('blog.search') }}" id="search-form" method="GET" class="w-full">
          <div class="relative">
            <input type="text" name="search" id="search-input"
              placeholder="Search posts, tags, users, categories... or / for actions" value="{{ $searchquery ?? '' }}"
              autocomplete="off" aria-controls="search-results"
              class="w-full rounded-lg border-0 bg-transparent px-4 py-2.5 font-mono text-sm text-foreground placeholder:text-xs placeholder:text-muted-foreground focus:outline-none" />
          </div>
        </form>
      </div>
      <button type="button" data-search-toggle-recent aria-expanded="false"
        class="rounded-full border border-border bg-card px-2.5 py-1 font-mono text-[11px] text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
        <i class="fas fa-clock mr-1" aria-hidden="true"></i><span data-search-recent-label>Recent</span>
      </button>
      <button type="button" data-search-close
        class="rounded-full border border-border bg-card px-2.5 py-1 font-mono text-[11px] text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
        Esc
      </button>
    </div>

    <div class="max-h-[72vh] overflow-y-auto scroll-py-1 p-2 sm:p-3">
      <div id="search-suggestions" class="hidden space-y-2">
        <section id="search-recent-section"
          class="overflow-hidden rounded-2xl border border-border bg-card p-1 transition-[max-height] duration-300 ease-out"
          style="max-height: 0px">
          <div class="flex items-center justify-between px-2 py-1.5">
            <span class="font-mono text-[11px] uppercase tracking-widest text-muted-foreground">Recent</span>
            <button type="button" data-search-clear-recent
              class="rounded-full px-2 py-0.5 font-mono text-[11px] text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
              Clear
            </button>
          </div>
          <div id="search-recent-body" class="max-h-64 overflow-y-auto px-1 pb-1">
            <div id="search-recent-loading"
              class="hidden px-3 py-4 text-center font-mono text-xs text-muted-foreground">
              <i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Loading...
            </div>
            <div id="search-recent-empty"
              class="hidden px-3 py-3 text-center font-mono text-xs text-muted-foreground">
              No recent searches yet.
            </div>
            <div id="search-recent-list" role="group" aria-label="Recent searches"></div>
          </div>
        </section>
      </div>

      <div id="search-default-state">
        <div class="flex items-center gap-3 px-3 py-2 font-mono text-xs text-muted-foreground">
          <span><kbd class="rounded bg-secondary px-1.5 py-0.5 font-mono text-xs text-foreground">#</kbd> Tags</span>
          <span><kbd class="rounded bg-secondary px-1.5 py-0.5 font-mono text-xs text-foreground">@</kbd> Users</span>
          <span><kbd class="rounded bg-secondary px-1.5 py-0.5 font-mono text-xs text-foreground">/</kbd> Actions</span>
        </div>

        <div data-search-section="pages" class="overflow-hidden rounded-2xl border border-border bg-card p-1">
          <div class="px-2 py-1.5 font-mono text-[11px] uppercase tracking-widest text-muted-foreground">Pages</div>
          <div role="group">
            @foreach(\App\Helpers\SearchListHelper::getPages() as $page)
              <a class="search-list-item" role="option" data-value="{{ $page['name'] }}"
                href="{{ $page['path'] }}">
                <i class="{{ $page['icon'] }}" aria-hidden="true"></i>{{ $page['name'] }}
              </a>
            @endforeach
          </div>
        </div>

        <div data-search-divider class="mx-2 my-2 h-px bg-border"></div>

        <div data-search-section="others" class="overflow-hidden rounded-2xl border border-border bg-card p-1">
          <div class="px-2 py-1.5 font-mono text-[11px] uppercase tracking-widest text-muted-foreground">Other</div>
          <div role="group">
            @foreach(\App\Helpers\SearchListHelper::getOthers() as $page)
              <a class="search-list-item" role="option" data-value="{{ $page['name'] }}"
                href="{{ $page['path'] }}">
                <i class="{{ $page['icon'] }}" aria-hidden="true"></i>{{ $page['name'] }}
              </a>
            @endforeach
          </div>
        </div>

        <div data-search-divider class="mx-2 my-2 h-px bg-border"></div>

        <div data-search-section="actions" class="space-y-2">
          @foreach(\App\Helpers\SearchListHelper::getMenuGroups() as $group)
            @if($group['items'] !== [])
              <div class="overflow-hidden rounded-2xl border border-border bg-card p-1">
                <div class="flex items-center justify-between px-2 py-1.5">
                  <span class="font-mono text-[11px] uppercase tracking-widest text-muted-foreground">{{ $group['title'] }}</span>
                  @if($loop->first)
                    <span class="font-mono text-[10px] text-muted-foreground">Type / to filter</span>
                  @endif
                </div>
                <div role="group" aria-label="{{ $group['title'] }}">
                  @foreach($group['items'] as $action)
                    <a class="search-list-item" role="option" data-action-item
                      data-action-label="{{ strtolower($action['name']) }}"
                      data-value="{{ $action['name'] }}" href="{{ $action['path'] }}">
                      <i class="{{ $action['icon'] }}" aria-hidden="true"></i>{{ $action['name'] }}
                    </a>
                  @endforeach
                </div>
              </div>
            @endif
          @endforeach
          <div id="search-actions-empty"
            class="hidden px-3 py-3 text-center font-mono text-xs text-muted-foreground">
            No actions found.
          </div>
        </div>
      </div>

      <div id="search-results" class="hidden" role="status" aria-live="polite"></div>
    </div>
  </div>
</div>
