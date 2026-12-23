@extends('layouts.dashboard')
@use(\App\Enums\Dashboard\PostOverviewSort)
@use(\App\Enums\Dashboard\PostOverviewTab)
@use(\App\Enums\PostStatus)
@use(\App\Helpers\UserStatsMenuHelper)

@push('vite')
  @vite('resources/js/timezone/timezone.js')
@endpush

@section('content')
@php
  $summaryGroups = UserStatsMenuHelper::getGroups([
    'total_likes'           => $total_likes ?? 0,
    'total_post_comments'   => $total_post_comments ?? 0,
    'total_post_views'      => $total_post_views ?? 0,
    'total_published_posts' => $total_published_posts ?? 0,
    'total_pending_posts'   => $total_pending_posts ?? 0,
    'total_draft_posts'     => $total_draft_posts ?? 0,
    'total_scheduled_posts' => $total_scheduled_posts ?? 0,
  ]);
@endphp

<div class="space-y-6">
  @foreach($summaryGroups as $group)
    @php
      $gridClass = $group['title'] === 'statuses'
        ? 'sm:grid-cols-2 xl:grid-cols-4'
        : 'sm:grid-cols-3';
      $tag =  $group['title'] === 'statuses'
        ? 'div'
        : 'a'; 
    @endphp

    <section>
      <p class="mb-3 font-mono text-[10px] uppercase tracking-[0.18em] text-muted-foreground">
        {{ ucfirst($group['title']) }}
      </p>

      <div class="grid gap-4 {{ $gridClass }}">
        @foreach($group['items'] as $card)
            @php
                $hasRoute = $tag === 'a' && !empty($card['action']);
                $cardTag = $hasRoute ? 'a' : 'div';
            @endphp
          <{{ $cardTag }} @if($hasRoute) href="{{ $card['action'] }}" @endif class="rounded-2xl border border-border bg-card p-5">
            <div class="flex items-center gap-3">
              <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $card['tone'] }}">
                <i class="{{ $card['icon'] }} text-sm" aria-hidden="true"></i>
              </span>
              <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-muted-foreground">{{ $card['label'] }}</p>
            </div>
            <div class="mt-4 flex items-end justify-between gap-3">
              <p class="font-display text-3xl font-bold tracking-tight text-foreground">
                {{ number_format((int) $card['value']) }}
              </p>
              @if($card['url'] && $card['url_label'])
                <a href="{{ $card['url'] }}"
                  class="font-mono text-[11px] text-primary transition-opacity hover:opacity-80">
                  {{ $card['url_label'] }}
                </a>
              @endif
            </div>
          </{{ $cardTag }}>
        @endforeach
      </div>
    </section>
  @endforeach
</div>

<div class="mt-6 rounded-2xl border border-border bg-card">
  <div class="flex flex-col gap-4 border-b border-border p-5 xl:flex-row xl:items-center xl:justify-between">
    <h2 class="font-display text-xl font-bold text-foreground">My Posts</h2>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
      <form method="GET" action="{{ route('dashboard.index') }}" class="relative">
        @if($filter->tab !== PostOverviewTab::ALL)
          <input type="hidden" name="tab" value="{{ $filter->tab->value }}">
        @endif
        @if($filter->sort !== PostOverviewSort::RECENT)
          <input type="hidden" name="sort" value="{{ $filter->sort->value }}">
        @endif
        <label for="posts-search" class="sr-only">Search titles</label>
        <i class="fas fa-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-muted-foreground" aria-hidden="true"></i>
        <input id="posts-search" type="search" name="search" value="{{ $filter->search }}"
          placeholder="Search titles"
          class="h-10 w-full rounded-xl border border-border bg-background pl-9 pr-3 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground hover:border-primary/40 focus:border-primary focus:ring-2 focus:ring-ring/30 sm:w-56">
      </form>

      <form method="GET" action="{{ route('dashboard.index') }}">
        @if($filter->tab !== PostOverviewTab::ALL)
          <input type="hidden" name="tab" value="{{ $filter->tab->value }}">
        @endif
        @if($filter->search)
          <input type="hidden" name="search" value="{{ $filter->search }}">
        @endif
        <label for="posts-sort" class="sr-only">Sort posts</label>
        <div class="relative">
          <select id="posts-sort" name="sort" onchange="this.form.submit()"
            class="h-10 w-full cursor-pointer appearance-none rounded-xl border border-border bg-background pl-3 pr-9 text-sm text-foreground outline-none transition-colors hover:border-primary/40 focus:border-primary focus:ring-2 focus:ring-ring/30 sm:w-48">
            @foreach(PostOverviewSort::cases() as $sort)
              <option value="{{ $sort->value }}" {{ $filter->sort === $sort ? 'selected' : '' }}>
                {{ $sort->label() }}
              </option>
            @endforeach
          </select>
          <i class="fas fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-muted-foreground" aria-hidden="true"></i>
        </div>
      </form>
    </div>
  </div>

  <div class="flex flex-wrap items-center gap-2 border-b border-border p-4">
    <div class="inline-flex items-center gap-1 rounded-xl border border-border bg-background p-1" aria-label="filter tabs">
    @foreach(PostOverviewTab::cases() as $tab)
       @php
        $count = match ($tab) {
          PostOverviewTab::ALL => null,
          PostOverviewTab::PUBLISHED => $total_published_posts ?? 0,
          PostOverviewTab::DRAFTS => $total_draft_posts ?? 0,
          PostOverviewTab::SCHEDULED => $total_scheduled_posts ?? 0,
          PostOverviewTab::PENDING => $total_pending_posts ?? 0,
        };
      @endphp
      <a href="{{ route('dashboard.index', $filter->query(['tab' => $tab === PostOverviewTab::ALL ? null : $tab->value, 'page' => null])) }}"
        @class([
          'rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors',
          'bg-primary text-primary-foreground' => $filter->tab === $tab,
          'text-muted-foreground hover:bg-secondary hover:text-foreground' => $filter->tab !== $tab,
        ])>
        {{ $tab->label() }} @if(! is_null($count))<b>{{ '(' . $count . ')'}}</b>@endif
      </a>
    @endforeach
  </div>

    @if($filter->search || $filter->tab !== PostOverviewTab::ALL || $filter->sort !== PostOverviewSort::RECENT)
      <a href="{{ route('dashboard.index') }}"
        class="ml-auto rounded-lg px-3 py-1.5 font-mono text-[11px] uppercase tracking-wide text-muted-foreground transition-colors hover:text-primary">
        Clear filters
      </a>
    @endif
  </div>

  <div class="divide-y divide-border">
    @forelse($posts as $post)
     
      @php
        $meta = match ($post->status) {
          PostStatus::SCHEDULED => 'Scheduled',
          PostStatus::PUBLISHED => 'Published: ' . ($post->published_at ?? $post->created_at)->format('M j'),
          PostStatus::DRAFT     => 'Created: ' . $post->created_at->format('M j'),
          PostStatus::PENDING   => 'Pending: ' . $post->created_at->format('M j'),
          PostStatus::BANNED    => 'Banned: ' . ($post->banned_at?->format('M j') ?? $post->created_at->format('M j')),
        };
      @endphp

      <article @class([
            'flex flex-col gap-4 p-5 transition-colors lg:flex-row lg:items-center lg:justify-between',
            'bg-emerald-200/10 hover:bg-emerald-300/10' => $post->status === PostStatus::PUBLISHED,
            'bg-amber-200/10 hover:bg-amber-300/10'   => $post->status === PostStatus::PENDING,
            'bg-sky-200/10 hover:bg-sky-300/10'       => $post->status === PostStatus::DRAFT,
            'bg-violet-200/10 hover:bg-violet-300/10' => $post->status === PostStatus::SCHEDULED,
            'bg-red-200/10 hover:bg-red-300/10'       => $post->status === PostStatus::BANNED,
          ])>
        <div class="min-w-0 flex-1">
          <a href="{{ route('single.post', $post->slug) }}"
            class="block truncate font-display text-lg font-bold text-foreground transition-colors hover:text-primary">
            {{ $post->title }}
          </a>
          <p  class="mt-1 font-mono text-[11px] text-muted-foreground">
            @if($post->status === PostStatus::SCHEDULED && $post->scheduled_at)
                 Scheduled for: 
                 <span data-datetime-utc="{{ $post->scheduled_at->toIso8601String() }}">
                     {{ user_timezone()->fromApp($post->scheduled_at)->format('M j, Y H:i') }}
                 </span>
             @else
               {{ $meta }}
             @endif
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-4 lg:justify-end">
          <div @class([
            'flex items-center gap-1.5 rounded-lg px-2.5 py-1 font-mono text-[11px] font-medium',
            'bg-emerald-500/10 text-emerald-400' => $post->status === PostStatus::PUBLISHED,
            'bg-amber-500/10 text-amber-400'     => $post->status === PostStatus::PENDING,
            'bg-sky-500/10 text-sky-400'         => $post->status === PostStatus::DRAFT,
            'bg-violet-500/10 text-violet-400'   => $post->status === PostStatus::SCHEDULED,
            'bg-red-500/10 text-red-400' => $post->status === PostStatus::BANNED,
          ])>
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            {{ $post->status->label() }}
          </div>

          <div class="flex items-center gap-4 font-mono text-xs text-muted-foreground">
            <span class="flex items-center gap-1.5" title="Likes">
              <i class="far fa-heart" aria-hidden="true"></i>
              {{ number_format($post->likes_count) }}
            </span>
            <span class="flex items-center gap-1.5" title="Comments">
              <i class="far fa-comment" aria-hidden="true"></i>
              {{ number_format($post->totalcomments_count ?? 0) }}
            </span>
            <span class="flex items-center gap-1.5" title="Views">
              <i class="far fa-eye" aria-hidden="true"></i>
              {{ number_format($post->views) }}
            </span>
          </div>

          <div class="flex items-center gap-2">
            <a href="{{ route('dashboard.post.stats', $post->slug) }}"
              class="inline-flex items-center gap-1.5 rounded-xl border border-border px-3 py-2 text-xs font-semibold text-muted-foreground transition-colors hover:border-primary hover:text-primary">
              <i class="fas fa-chart-line text-[11px]" aria-hidden="true"></i>
              Stats
            </a>

            <div class="flex items-center gap-1.5">
          
          <button id="dropdownMenu-{{ $post->id }}" data-dropdown-toggle="dropdown-{{ $post->id }}" type="button"
            aria-label="More actions"
            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-border bg-background text-muted-foreground transition-colors hover:border-primary hover:text-primary">
            <i class="fas fa-ellipsis-h text-xs" aria-hidden="true"></i>
          </button>

          <div id="dropdown-{{ $post->id }}"
            class="z-10 hidden w-44 divide-y divide-border rounded-xl border border-border bg-card shadow-lg">
            <ul class="py-1 text-sm text-card-foreground" aria-labelledby="dropdownMenu-{{ $post->id }}">
             <li>
              <a href="{{ route('single.post', $post->slug) }}" aria-label="View {{ $post->title }}"
                 class="flex w-full items-center gap-3 px-4 py-2 text-left text-xs font-medium text-secondary-foreground transition-colors hover:bg-foreground/10">
                <i class="fas fa-eye text-xs" aria-hidden="true"></i>
                View post
              </a></li>
             <li>
             <a href="{{ route('edit.post', $post->slug) }}" aria-label="Edit {{ $post->title }}"
               class="flex w-full items-center gap-3 px-4 py-2 text-left text-xs font-medium text-blue-400 transition-colors hover:bg-blue-400/10">
               <i class="fas fa-pen text-xs" aria-hidden="true"></i>
               Edit post
             </a></li>
              @if($post->status->canToggle())
              <li>
                <form method="POST" action="{{ route('toggle.post.status', $post->slug) }}"
                  onsubmit="return confirm('{{ $post->status->toggleLabel() }} this post?');">
                  @csrf
                  @method('PUT')
                  <button type="submit"
                    class="flex w-full items-center gap-3 px-4 py-2 text-left text-xs font-medium text-amber-400 transition-colors hover:bg-amber-400/10">
                    <i class="fas {{ $post->status->toggleIcon() }} text-xs" aria-hidden="true"></i>
                    {{ $post->status->toggleLabel() }}
                  </button>
                </form>
              </li>
              @endif
              <li>
                <form method="POST" action="{{ route('delete.post', $post->slug) }}"
                  onsubmit="return confirm('Are you sure you want to delete this post?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                    class="flex w-full items-center gap-3 px-4 py-2 text-left text-xs font-medium text-destructive transition-colors hover:bg-destructive/10">
                    <i class="fas fa-trash" aria-hidden="true"></i>
                    Delete post
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </div>
          </div>
        </div>
      </article>
    @empty
      <div class="p-10 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-secondary text-muted-foreground">
          <i class="fas fa-image" aria-hidden="true"></i>
        </span>
        <p class="mt-3 font-display text-base font-semibold text-foreground">No posts found</p>
        <p class="mt-1 text-sm text-muted-foreground">
          @if($filter->search)
            No posts match "{{ $filter->search }}".
          @else
            Your posts will appear here once you write one.
          @endif
        </p>
      </div>
    @endforelse
  </div>
</div>

<div class="mt-6">
  {{ $posts->links() }}
</div>
@endsection
