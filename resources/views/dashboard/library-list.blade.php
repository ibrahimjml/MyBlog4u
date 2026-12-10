@extends('layouts.dashboard')

@section('content')
  <div data-library-list data-list-slug="{{ $list->slug }}">
    <div data-list-card data-list-slug="{{ $list->slug }}" data-list-name="{{ $list->name }}"
      data-list-description="{{ $list->description }}" data-list-public="{{ $list->is_public ? 1 : 0 }}"
      data-list-default="{{ $list->isDefault() ? 1 : 0 }}"
      class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div class="min-w-0">
        <a href="{{ route('library-list.index') }}"
          class="inline-flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.16em] text-muted-foreground transition-colors hover:text-primary">
          <i class="fas fa-arrow-left text-[10px]" aria-hidden="true"></i>
          My library
        </a>
        <h1 class="mt-2 truncate font-display text-xl font-bold text-foreground" data-list-name>
          {{ $list->name }}<span class="text-primary">.</span>
        </h1>
        <p class="mt-1 text-sm text-muted-foreground" data-list-description>
          {{ $list->description ?: 'Posts saved to this list.' }}
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] text-muted-foreground">
        <x-bookmark-list-visibility :list="$list" />
        <span class="rounded-full border border-border bg-background px-2.5 py-1">
          {{ number_format($posts->total()) }} {{ Str::plural('post', $posts->total()) }}
        </span>
        <x-bookmark-list-menu :list="$list" />
      </div>
    </div>

    @if ($posts->isEmpty())
      <div class="rounded-2xl border border-dashed border-border p-10 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-border bg-secondary">
          <i class="far fa-bookmark text-xl text-muted-foreground" aria-hidden="true"></i>
        </span>
        <p class="mt-4 font-display text-base font-semibold text-foreground">Nothing saved here yet</p>
        <p class="mt-1 text-sm text-muted-foreground">Save a post and choose this list from the save menu.</p>
        <a href="{{ route('blog') }}"
          class="mt-5 inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-primary-foreground transition-opacity hover:opacity-90">
          Browse the blog
        </a>
      </div>
    @else
      <div class="space-y-4">
        @foreach ($posts as $post)
          <x-library-post :post="$post" :list="$list" />
        @endforeach
      </div>

      <div class="mt-6">
        {{ $posts->links() }}
      </div>
    @endif
  </div>

  @include('partials.edit-bookmark-list-modal')
@endsection
