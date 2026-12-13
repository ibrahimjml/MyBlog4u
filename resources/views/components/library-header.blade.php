@props(['tab'])

  <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <h1 class="font-display text-xl font-bold text-foreground">My library<span class="text-primary">.</span></h1>
      <p class="mt-1 font-mono text-[11px] uppercase tracking-[0.16em] text-muted-foreground">
        Every list you curate, in one place
      </p>
    </div>

    <a href="{{ route('blog') }}"
      class="inline-flex items-center gap-2 rounded-xl border border-border bg-background px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-foreground transition-colors hover:border-primary/40">
      <i class="fas fa-arrow-left text-primary" aria-hidden="true"></i>
      Browse posts
    </a>
  </div>

<nav aria-label="Library sections" class="mb-6">
  <div role="tablist" class="inline-flex items-center gap-1 rounded-xl border border-border bg-secondary/50 p-1">
    @foreach (\App\Enums\BookmarkList\LibraryTab::cases() as $item)
      <a href="{{ route('library-list.index', ['tab' => $item->value]) }}" role="tab"
        aria-selected="{{ $tab === $item ? 'true' : 'false' }}"
        @class([
            'inline-flex items-center gap-2 rounded-lg px-4 py-2 text-xs font-bold uppercase tracking-wide transition-colors',
            'bg-primary text-primary-foreground shadow-sm' => $tab === $item,
            'text-muted-foreground hover:text-foreground' => $tab !== $item,
        ])>
        <i class="{{ $item->icon() }} text-[11px]" aria-hidden="true"></i>
        {{ $item->label() }}
      </a>
    @endforeach
  </div>
</nav>
