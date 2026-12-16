<div id="search-list-container"
  data-suggestions-url="{{ route('search.suggestions') }}"
  data-log-url="{{ route('search.log') }}"
  data-clear-url="{{ route('search.history.clear') }}"
  data-authenticated="{{ auth()->check() ? '1' : '0' }}"
  class="hidden fixed inset-0 z-[60] flex items-start justify-center bg-foreground/50 p-4 backdrop-blur-sm sm:p-6 md:p-8">
  <div data-slot="command-list"
    class="w-full max-w-2xl overflow-hidden rounded-3xl border border-border bg-card text-card-foreground shadow-2xl"
    role="listbox" tabindex="-1" aria-label="Suggestions">
    <div class="flex items-center gap-3 border-b border-border bg-secondary/60 px-4 py-3">
      <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-sm text-primary-foreground">
        <i class="fas fa-search" aria-hidden="true"></i>
      </div>
      <div class="flex-1">
        <form action="{{ route('blog.search') }}" id="search-form" method="GET" class="w-full">
          <div class="relative">
            <input type="text" name="search" id="search-input"
              placeholder="Search posts, tags, users, categories..." value="{{ $searchquery ?? '' }}"
              autocomplete="off" aria-controls="search-results"
              class="w-full rounded-lg border-0 bg-transparent px-4 py-2.5 font-mono text-sm text-foreground placeholder:text-xs placeholder:text-muted-foreground focus:outline-none" />
          </div>
        </form>
      </div>
      <button type="button" data-search-close
        class="rounded-full border border-border bg-card px-2.5 py-1 font-mono text-[11px] text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
        Esc
      </button>
    </div>

    <div class="max-h-[72vh] overflow-y-auto scroll-py-1 p-2 sm:p-3">
      <div id="search-suggestions" class="hidden space-y-2">
        <section id="search-recent-section"
          class="overflow-hidden rounded-2xl border border-border bg-card p-1">
          <div class="flex items-center justify-between px-2 py-1.5">
            <span class="font-mono text-[11px] uppercase tracking-widest text-muted-foreground">Recent</span>
            <button type="button" data-search-clear-recent
              class="rounded-full px-2 py-0.5 font-mono text-[11px] text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
              Clear
            </button>
          </div>
          <div id="search-recent-list" role="group" aria-label="Recent searches"></div>
        </section>
      </div>

      <div id="search-default-state">
        <div class="flex items-center gap-3 px-3 py-2 font-mono text-xs text-muted-foreground">
          <span><kbd class="rounded bg-secondary px-1.5 py-0.5 font-mono text-xs text-foreground">#</kbd> Tags</span>
          <span><kbd class="rounded bg-secondary px-1.5 py-0.5 font-mono text-xs text-foreground">@</kbd> Users</span>
        </div>
        <!-- pages -->
        <div class="overflow-hidden rounded-2xl border border-border bg-card p-1">
          <div class="px-2 py-1.5 font-mono text-[11px] uppercase tracking-widest text-muted-foreground">Pages</div>
          <div role="group">
            <div class="search-list-item" role="option" data-value="Home feed"
              onclick="window.location.href='{{ route('home') }}'"><i class="fas fa-home" aria-hidden="true"></i>Home feed</div>
            <div class="search-list-item" role="option" data-value="Write a post"
              onclick="@redirectUrl(fn() => route('createpage'))"><i class="fas fa-pen" aria-hidden="true"></i>Write a post</div>
            <div class="search-list-item" role="option" data-value="Blog"
              onclick="window.location.href='{{ route('blog') }}'"><i class="fas fa-image" aria-hidden="true"></i>Blog</div>
            @auth
              <div class="search-list-item" role="option" data-value="My Library"
                onclick="@redirectUrl(fn() => route('library-list.index'))">
                <i class="far fa-bookmark" aria-hidden="true"></i>My Library
              </div>
            @else
               <a class="search-list-item" role="option" data-value="My Saved"
                 href="{{route('bookmarks')}}">
                 <i class="far fa-bookmark" aria-hidden="true"></i>Saved
               </a>
            @endauth
            <a class="search-list-item" role="option" data-value="Latest News" href="{{ route('news') }}"
              rel="nofollow"><i class="fas fa-rss" aria-hidden="true"></i>Latest News</a>
            <div class="search-list-item" role="option" data-value="Profile"
              onclick="@redirectUrl(fn() => route('profile.home', auth()->user()->username))"><i class="far fa-user"
                aria-hidden="true"></i>Profile</div>
            <div class="search-list-item" role="option" data-value="Settings"
              onclick="@redirectUrl(fn() => route('info'))"><i class="fas fa-cog" aria-hidden="true"></i>Settings</div>
          </div>
        </div>

        <div class="mx-2 my-2 h-px bg-border"></div>

        <div class="overflow-hidden rounded-2xl border border-border bg-card p-1">
          <div class="px-2 py-1.5 font-mono text-[11px] uppercase tracking-widest text-muted-foreground">Other</div>
          <div role="group">
            @foreach($footerPages as $page)
              <div class="search-list-item" role="option" data-value="{{ $page->slug }}"
                onclick="window.location.href='{{ route('custom.page', $page->slug) }}'"><i class="fas fa-palette"
                  aria-hidden="true"></i>{{ $page->title }}</div>
            @endforeach
          </div>
        </div>
      </div>

      <div id="search-results" class="hidden" role="status" aria-live="polite"></div>
    </div>
  </div>
</div>


