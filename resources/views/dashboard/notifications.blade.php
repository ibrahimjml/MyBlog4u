@extends('layouts.dashboard')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
    <h1 class="font-display text-xl font-bold text-foreground">My Notifications<span class="text-primary">.</span></h1>
    <p class="mt-1 font-mono text-[11px] uppercase tracking-[0.16em] text-muted-foreground">
      Stay updated with likes, comments, follows and more
    </p>
  </div>

  <div class="flex flex-wrap items-center gap-2">
    <form id="dashboard-mark-all" action="{{ route('notifications.readall') }}" method="GET"></form>
    <button form="dashboard-mark-all" type="submit"
      class="inline-flex items-center gap-2 rounded-xl border border-border bg-background px-3 py-2 text-xs font-semibold text-muted-foreground transition-colors hover:border-primary hover:text-primary">
      <i class="fas fa-check text-[11px]" aria-hidden="true"></i>
      Mark all read
    </button>

    @if($user->unreadNotifications()->count() > 0)
      <form action="{{ route('notifications.deleteAll') }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit"
          class="inline-flex items-center gap-2 rounded-xl border border-border bg-background px-3 py-2 text-xs font-semibold text-muted-foreground transition-colors hover:border-destructive hover:text-destructive">
          <i class="fas fa-trash text-[11px]" aria-hidden="true"></i>
          Delete all
        </button>
      </form>
    @endif
  </div>
</div>

<div class="mt-6 overflow-hidden rounded-2xl border border-border bg-card">
  <div class="border-b border-border p-4">
    <div id="notifications-page-filters" data-route="{{ route('dashboard.notifications') }}" class="flex flex-wrap gap-2">
      @foreach($filters as $filter)
        <button type="button" data-filter="{{ $filter['value'] }}"
          aria-pressed="{{ $filter['value'] === $activeType ? 'true' : 'false' }}"
          @class([
            'notification-filter-btn rounded-full border px-3 py-1.5 text-[11px] font-medium transition-colors',
            'border-primary bg-primary text-primary-foreground' => $filter['value'] === $activeType,
            'border-border bg-card text-muted-foreground hover:border-primary hover:text-primary' => $filter['value'] !== $activeType,
          ])>
          {{ $filter['label'] }}
        </button>
      @endforeach
    </div>
  </div>

  <ul id="notifications-list" data-notification-list class="divide-y divide-border p-2">
    @include('dashboard.partials.notifications-ajax', ['notifications' => $notifications])
  </ul>
</div>

<x-load-more
  button-id="load-more-notifications"
  container="notifications-list"
  :route="route('dashboard.notifications')"
  page-name="notifications_page"
  :current-page="$notifications->currentPage()"
  :has-more="$notifications->hasMorePages()"
  button-text="Load More Notifications"
  end-id="notifications-reach-end"
/>
@endsection
