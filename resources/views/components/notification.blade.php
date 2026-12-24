<li class="notification-item flex items-start gap-3 rounded-xl border border-transparent p-3 transition-colors hover:border-border hover:bg-secondary/40"
  data-type="{{ $notification['type'] }}" data-notification-id="{{ $notification['id'] }}">
  {{-- unread badge --}}
  <span class="mt-1.5 shrink-0" aria-label="{{ $notification['is_unread'] ? 'Unread' : 'Read' }}">
    @if($notification['is_unread'])
      <i class="fas fa-circle text-[7px] text-primary"></i>
    @else
      <i class="fas fa-circle text-[7px] text-border"></i>
    @endif
  </span>

  @if($notification['has_user'])
    <a href="{{ $notification['profile_url'] }}" class="shrink-0">
      <img src="{{ $notification['avatar'] }}?v={{ $notification['avatar_version'] }}"
        class="h-9 w-9 rounded-full border border-border object-cover" alt="">
    </a>
  @else
    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary text-muted-foreground">
      <i class="{{ $notification['type_icon'] }} text-[11px]" aria-hidden="true"></i>
    </span>
  @endif

  <div class="min-w-0 flex-1 text-left">
    <a href="{{ $notification['url'] }}" @class([
      'block break-words text-xs leading-5 transition-colors hover:text-primary',
      'font-semibold text-foreground' => $notification['is_unread'],
      'font-medium text-muted-foreground' => ! $notification['is_unread'],
    ])>
      {!! $notification['message'] !!}
    </a>

    <div class="mt-1.5 flex flex-wrap items-center gap-2">
      <span class="inline-flex items-center gap-1 text-[10px] text-muted-foreground">
        <i class="{{ $notification['type_icon'] }} text-primary" aria-hidden="true"></i>
        {{ $notification['type_label'] }}
      </span>
      <span class="text-[10px] text-muted-foreground">&middot;</span>
      <small class="text-[10px] text-muted-foreground">{{ $notification['created_at_human'] }}</small>

      @if($notification['can_accept_follow'])
        <form action="{{ route('follow.accept', $notification['follower_id']) }}" method="POST" class="ml-auto">
          @csrf
          <button type="submit"
            class="rounded-full bg-primary px-2.5 py-1 text-[10px] font-semibold text-primary-foreground transition-opacity hover:opacity-80">
            Accept
          </button>
        </form>
      @endif

      <form action="{{ $notification['delete_url'] }}" method="POST" @class(['ml-auto' => ! $notification['can_accept_follow']])>
        @csrf
        @method('DELETE')
        <button type="submit" title="Delete notification"
          class="flex h-5 w-5 items-center justify-center rounded-full bg-destructive text-[10px] text-destructive-foreground transition-opacity hover:opacity-80">
          <i class="fas fa-times text-[9px]" aria-hidden="true"></i>
        </button>
      </form>
    </div>
  </div>
</li>
