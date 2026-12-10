@props(['post', 'list'])

<article data-library-post data-post-slug="{{ $post->slug }}"
  class="group rounded-2xl border border-border bg-card p-4 transition-colors duration-200 hover:border-primary/40 sm:p-5">

  <div class="flex items-start justify-between gap-3">
    <div class="flex min-w-0 items-center gap-3">
      <a href="{{ route('profile.home', $post->user->username) }}" class="shrink-0">
        <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
          class="h-8 w-8 rounded-full border border-border object-cover">
      </a>
      <div class="min-w-0">
        <a href="{{ route('profile.home', $post->user->username) }}"
          class="truncate font-display text-sm font-semibold text-foreground transition-colors hover:text-primary">
          {{ $post->user->username }}
        </a>
        <p class="font-mono text-[11px] text-muted-foreground">{{ $post->created_at->diffForHumans() }}</p>
      </div>
    </div>

    <div class="relative shrink-0">
      <button type="button" data-post-menu-trigger aria-label="Post options" title="Post options"
        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-border bg-secondary text-muted-foreground transition-colors hover:text-primary">
        <i class="fas fa-ellipsis-v text-xs" aria-hidden="true"></i>
      </button>

      <div data-post-menu
        class="absolute right-0 top-10 z-20 hidden w-44 overflow-hidden rounded-xl border border-border bg-card py-1 text-left shadow-xl">
        <button type="button" data-post-action="note"
          class="flex w-full items-center gap-2.5 px-3 py-2 text-sm text-foreground transition-colors hover:bg-secondary">
          <i class="fas fa-pen w-4 text-center text-xs text-muted-foreground" aria-hidden="true"></i>
          Add note
        </button>
        <button type="button" data-post-action="remove"
          class="flex w-full items-center gap-2.5 px-3 py-2 text-sm text-destructive transition-colors hover:bg-destructive/10">
          <i class="fas fa-trash w-4 text-center text-xs" aria-hidden="true"></i>
          Remove item
        </button>
      </div>
    </div>
  </div>

  {{-- Note above the post, Medium-style --}}
  <div data-note-editor class="mt-3 rounded-xl border border-transparent transition-colors focus-within:border-border">
    <textarea data-note-input rows="1" maxlength="1000" placeholder="Add a note about this post..."
      class="w-full resize-none border-0 bg-transparent px-1 py-1 text-sm text-foreground outline-none placeholder:text-muted-foreground focus:ring-0">{{ $post->pivot?->note }}</textarea>

    <div data-note-actions class="mb-1 mt-1 hidden flex items-center justify-end gap-2">
      <button type="button" data-note-cancel
        class="rounded-lg px-2.5 py-1 font-mono text-[11px] text-muted-foreground transition-colors hover:text-foreground">
        Cancel
      </button>
      <button type="button" data-note-save
        class="rounded-lg bg-primary px-3 py-1 font-mono text-[11px] font-semibold text-primary-foreground transition-opacity hover:opacity-90">
        Done
      </button>
    </div>
  </div>

  <div class="mt-3 flex items-start gap-4">
    <a href="{{ route('single.post', $post->slug) }}" class="min-w-0 flex-1">
      <h2 class="font-display text-lg font-semibold leading-snug line-clamp-2 transition-colors group-hover:text-primary">
        {{ $post->title }}
      </h2>
      @if ($post->short_excerpt)
        <p class="mt-2 font-sans text-sm leading-relaxed text-muted-foreground line-clamp-3">
          {!! $post->short_excerpt !!}
        </p>
      @endif
    </a>

    <a href="{{ route('single.post', $post->slug) }}"
      class="hidden h-20 w-28 shrink-0 overflow-hidden rounded-xl bg-secondary sm:block">
      <img loading="lazy" src="{{ $post->image_url }}" alt="{{ $post->title }}"
        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
    </a>
  </div>

  <div
    class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 border-t border-border pt-3 font-mono text-[11px] text-muted-foreground">
    @if ($post->likes_count)
      <span>{{ $post->likes_count }} {{ Str::plural('like', $post->likes_count) }}</span>
    @endif
    @if ($post->totalcomments_count ?? $post->comments_count)
      <span>{{ $post->totalcomments_count ?? $post->comments_count }}
        {{ Str::plural('comment', $post->totalcomments_count ?? $post->comments_count) }}</span>
    @endif
    <span class="ml-auto">{{ $post->readingMinutes }} min</span>
  </div>
</article>
