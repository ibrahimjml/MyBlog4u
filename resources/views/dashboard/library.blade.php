@extends('layouts.dashboard')

@section('content')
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
        <div data-list-card data-list-slug="{{ $list->slug }}" data-list-name="{{ $list->name }}"
          data-list-description="{{ $list->description }}" data-list-public="{{ $list->is_public ? 1 : 0 }}"
          data-list-default="{{ $list->isDefault() ? 1 : 0 }}"
          class="group flex flex-col gap-4 rounded-2xl border border-border bg-card p-5 transition-colors duration-300 hover:border-primary/40">
          <div class="flex items-start justify-between gap-3">
            <span
              class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-secondary text-primary transition-transform duration-300 group-hover:scale-105">
              <i class="fas fa-bookmark" aria-hidden="true"></i>
            </span>

            <div class="flex items-center gap-2">
              <x-bookmark-list-visibility :list="$list" />
              <x-bookmark-list-menu :list="$list" />
            </div>
          </div>

          <div class="min-w-0">
            <a href="{{ route('library-list.show', $list) }}"
              class="block truncate font-display text-lg font-semibold text-foreground transition-colors group-hover:text-primary"
              data-list-name>
              {{ $list->name }}
            </a>
            <p class="mt-1 line-clamp-2 text-sm text-muted-foreground" data-list-description>
              {{ $list->description ?: 'No description yet.' }}
            </p>
          </div>

          <div class="mt-auto flex items-center justify-between border-t border-border pt-3 font-mono text-[11px] text-muted-foreground">
            <span>{{ number_format($list->posts_count) }} {{ Str::plural('post', $list->posts_count) }}</span>
            <a href="{{ route('library-list.show', $list) }}"
              class="flex items-center gap-1.5 text-primary transition-transform duration-300 group-hover:translate-x-0.5">
              Open <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @endif

  @include('partials.edit-bookmark-list-modal')
@endsection
