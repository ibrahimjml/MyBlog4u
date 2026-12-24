<div style="display: none;"
  class="notification-menu flex h-[420px] w-[calc(100vw-1rem)] max-w-[460px] flex-col overflow-hidden rounded-2xl border border-border bg-card font-mono text-xs text-card-foreground shadow-xl sm:w-[460px]">
  <!-- header -->
  <div class="flex shrink-0 items-center justify-between gap-3 border-b border-border p-4">
    <div class="flex items-center gap-3">
      <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary/10 text-primary">
        <i class="fas fa-bell text-sm" aria-hidden="true"></i>
      </span>
      <div>
        <p class="font-display text-sm font-semibold text-foreground">Notifications</p>
        <p class="text-[10px] text-muted-foreground">
          {{ $unreadNotificationsCount }} unread
        </p>
      </div>
    </div>

    <div class="flex items-center gap-1">
      <form id="marksall" action="{{ route('notifications.readall') }}" method="GET"></form>
      <button form="marksall" type="submit" title="Mark all as read"
        class="flex h-8 w-8 items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
        <i class="fas fa-check text-xs"></i>
      </button>

      @if($unreadNotificationsCount > 0)
        <form action="{{ route('notifications.deleteAll') }}" method="POST">
          @csrf
          @method('DELETE')
          <button title="Delete all" type="submit"
            class="flex h-8 w-8 items-center justify-center rounded-xl text-muted-foreground transition-colors hover:bg-secondary hover:text-destructive">
            <i class="fas fa-trash text-xs"></i>
          </button>
        </form>
      @endif
    </div>
  </div>

  <!-- filters -->
  <div class="shrink-0 border-b border-border p-3">
    <div id="notification-filters" class="flex flex-wrap gap-1.5">
      @foreach($filters as $filter)
        <button type="button"
          @class([
            'filter-btn rounded-full border px-3 py-1.5 text-[11px] font-medium transition-colors',
            'border-primary bg-primary text-primary-foreground' => $filter['value'] === 'all',
            'border-border bg-card text-muted-foreground hover:border-primary hover:text-primary' => $filter['value'] !== 'all',
          ])
          data-type="{{ $filter['value'] }}">
          {{ $filter['label'] }}
        </button>
      @endforeach
    </div>
  </div>

  <!-- scrollable body -->
  <div class="min-h-0 flex-1 overflow-y-auto p-2">
    <ul data-notification-list class="space-y-1">
      @forelse($notifications as $notification)
        @include('components.notification', ['notification' => $notification])
      @empty
        <li class="flex flex-col items-center justify-center gap-2 py-8 text-center text-muted-foreground">
          <span class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary">
            <i class="fas fa-bell-slash text-sm" aria-hidden="true"></i>
          </span>
          <span>No new notifications.</span>
        </li>
      @endforelse
    </ul>
  </div>

  <!-- fixed footer -->
  <a href="{{ route('dashboard.notifications') }}"
    class="flex shrink-0 items-center justify-between gap-2 border-t border-border bg-secondary/40 px-4 py-3 text-xs font-semibold text-muted-foreground transition-colors hover:text-primary">
    <span>View all notifications</span>
    <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
  </a>
</div>
