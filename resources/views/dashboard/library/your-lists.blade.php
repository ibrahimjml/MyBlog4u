@if ($lists->isEmpty())
      <div class="rounded-2xl border border-dashed border-border p-10 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-border bg-secondary">
          <i class="far fa-bookmark text-xl text-muted-foreground" aria-hidden="true"></i>
        </span>
        <p class="mt-4 font-display text-base font-semibold text-foreground">Your library is empty</p>
        <p class="mt-1 text-sm text-muted-foreground">
          Save a post and it will land in your reading list.
        </p>
        <a href="{{ route('blog') }}"
          class="mt-5 inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-primary-foreground transition-opacity hover:opacity-90">
          <i class="fas fa-bookmark" aria-hidden="true"></i>
          Find something to read
        </a>
      </div>
    @else
      <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($lists as $list)
          <x-bookmark-list-card :list="$list" owned />
        @endforeach
      </div>
    @endif