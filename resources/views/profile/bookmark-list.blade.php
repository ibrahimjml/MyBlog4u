<x-layout>

  <div class="mx-auto w-full max-w-6xl px-4 pb-16 pt-6 sm:px-6">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-mono text-[11px] text-muted-foreground">
      <a href="{{ route('home') }}" class="transition-colors hover:text-foreground">~/home</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('profile.home', ['user' => $user->username]) }}"
        class="transition-colors hover:text-foreground">{{ '@' . $user->username }}</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('profile.lists', ['user' => $user->username]) }}"
        class="transition-colors hover:text-foreground">lists</a>
      <span aria-hidden="true">/</span>
      <span class="text-foreground">{{ $list->slug }}</span>
    </nav>

    <div class="mt-4 flex flex-col gap-4 rounded-2xl border border-border bg-card p-5 sm:flex-row sm:items-end sm:justify-between">
      <div class="min-w-0">
        <p class="font-mono text-[11px] text-muted-foreground">~/list</p>
        <h1 class="mt-1 truncate font-display text-3xl font-bold text-foreground">
          {{ $list->name }}<span class="text-primary">.</span>
        </h1>
        <p class="mt-2 max-w-2xl text-sm text-muted-foreground">
          {{ $list->description ?: 'Posts saved to this list.' }}
        </p>
        <span class="flex items-center gap-2 mt-3 font-mono text-[11px] text-muted-foreground">
          <img src="{{ $list->user->avatar_url }}" class="h-6 w-6 rounded-xl">
          <a href="{{ route('profile.home', ['user' => $user->username]) }}"
            class="text-primary transition-opacity hover:opacity-80">{{ '@' . $user->username }}</a>
        </span>
      </div>

      <div class="flex flex-wrap items-center gap-2 font-mono text-[11px]">
        <span class="rounded-full border border-border bg-background px-2.5 py-1 text-muted-foreground">
          {{ number_format($list->posts_count) }} {{ Str::plural('post', $list->posts_count) }}
        </span>

        <span class="rounded-full border border-border bg-background px-2.5 py-1 text-muted-foreground">
          <span data-saved-list-count>{{ number_format($list->savers_count) }}</span> saved
        </span>

        @auth
          @if (auth()->user()->is($user))
            <a href="{{ route('library-list.show', $list) }}"
              class="rounded-full bg-primary px-3 py-1.5 font-semibold text-primary-foreground transition-opacity hover:opacity-90">
              Manage list
            </a>
          @else
            <button type="button" data-saved-list-toggle data-list-uuid="{{ $list->uuid }}"
              data-saved="{{ $isSaved ? '1' : '0' }}"
              class="inline-flex items-center gap-2 rounded-full border border-border bg-background px-3 py-1.5 font-semibold text-foreground transition-colors hover:border-primary hover:text-primary disabled:opacity-60">
              <i class="{{ $isSaved ? 'fas text-primary' : 'far' }} fa-bookmark" aria-hidden="true"></i>
              <span data-saved-list-label>{{ $isSaved ? 'Saved' : 'Save list' }}</span>
            </button>
            <button type="button" onclick="openReportModal('report-bookmark-list-modal')" title="Report list"
              class="inline-flex items-center gap-2 rounded-full border border-border bg-background px-3 py-1.5 font-semibold text-foreground transition-colors hover:border-destructive hover:text-destructive">
              <i class="fas fa-flag" aria-hidden="true"></i>
              Report list
            </button>
          @endif
        @else
          <a href="{{ route('login') }}"
            class="inline-flex items-center gap-2 rounded-full border border-border bg-background px-3 py-1.5 font-semibold text-foreground transition-colors hover:border-primary hover:text-primary">
            <i class="far fa-bookmark" aria-hidden="true"></i>
            Sign in to save
          </a>
        @endauth
      </div>
    </div>

    @if ($posts->isEmpty())
      <div class="mt-8 rounded-2xl border border-dashed border-border p-10 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-border bg-secondary">
          <i class="far fa-bookmark text-xl text-muted-foreground" aria-hidden="true"></i>
        </span>
        <p class="mt-4 font-display text-base font-semibold text-foreground">Nothing saved here yet</p>
        <p class="mt-1 text-sm text-muted-foreground">This list does not contain any published posts.</p>
      </div>
    @else
      <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
        @foreach ($posts as $post)
          <x-profile.post-card :post="$post" />
        @endforeach
      </div>

      <div class="mt-8">
        {{ $posts->links() }}
      </div>
    @endif
  </div>

  @auth
    @unless (auth()->user()->is($user))
      @include('profile.partials.report-bookmark-list', ['list' => $list, 'user' => $user])
    @endunless
  @endauth

</x-layout>
