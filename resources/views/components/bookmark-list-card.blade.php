@props(['list', 'owned' => false])

@php
  $href = $owned
      ? route('library-list.show', $list)
      : route('profile.list', ['user' => $list->user->username, 'listSlug' => $list->slug]);
@endphp

<div
  @if ($owned)
    data-list-card
    data-list-slug="{{ $list->slug }}"
    data-list-name="{{ $list->name }}"
    data-list-description="{{ $list->description }}"
    data-list-public="{{ $list->is_public ? 1 : 0 }}"
    data-list-default="{{ $list->isDefault() ? 1 : 0 }}"
  @endif
  class="group flex flex-col gap-4 rounded-2xl border border-border bg-card p-5 transition-colors duration-300 hover:border-primary/40">
  <div class="flex items-start justify-between gap-3">
    <span
      class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-secondary text-primary transition-transform duration-300 group-hover:scale-105">
      <i class="fas fa-bookmark" aria-hidden="true"></i>
    </span>

    <div class="flex items-center gap-2">
      @if ($owned)
        <x-bookmark-list-visibility :list="$list" />
        <x-bookmark-list-menu :list="$list" />
      @else
        <a href="{{ route('profile.home', ['user' => $list->user->username]) }}"
          class="inline-flex items-center gap-1.5 rounded-full bg-secondary px-2.5 py-1 font-mono text-[10px] uppercase tracking-wide text-muted-foreground transition-colors hover:text-primary"
          title="View curator">
          <i class="fas fa-user text-[10px]" aria-hidden="true"></i>
          {{ '@' . $list->user->username }}
        </a>
      @endif
    </div>
  </div>

  <div class="min-w-0">
    <a href="{{ $href }}"
      class="block truncate font-display text-lg font-semibold text-foreground transition-colors group-hover:text-primary"
      data-list-name>
      {{ $list->name }}
    </a>
    <p class="mt-1 line-clamp-2 text-sm text-muted-foreground" data-list-description>
      {{ $list->description ?: 'No description yet.' }}
    </p>
  </div>

  <div
    class="mt-auto flex items-center justify-between border-t border-border pt-3 font-mono text-[11px] text-muted-foreground">
    <span class="flex items-center gap-3">
      <span>{{ number_format($list->posts_count) }} {{ Str::plural('post', $list->posts_count) }}</span>
      @unless ($owned)
        <span>{{ number_format($list->savers_count) }} saved</span>
      @endunless
    </span>
    <a href="{{ $href }}"
      class="flex items-center gap-1.5 text-primary transition-transform duration-300 group-hover:translate-x-0.5">
      Open <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
    </a>
  </div>
</div>
