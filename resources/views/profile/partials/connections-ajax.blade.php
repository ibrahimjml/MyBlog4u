@forelse($connections as $connection)
    @php $card = \App\Http\Resources\UserCardResource::make($connection)->resolve(); @endphp

    <div class="flex items-center gap-3 rounded-xl px-2 py-2 transition-colors hover:bg-secondary">
        <a href="{{ $card['url'] }}" class="flex min-w-0 flex-1 items-center gap-3">
            <img src="{{ $card['avatar_url'] }}" alt="{{ $card['name'] }}" loading="lazy"
                class="h-10 w-10 shrink-0 rounded-full border border-border object-cover">
            <div class="min-w-0">
                <strong class="block truncate text-sm font-semibold text-foreground">{{ $card['name'] }}</strong>
                <small class="block truncate font-mono text-[10px] text-muted-foreground">{{ '@' . $card['username'] }}</small>
                @if(! empty($card['bio']))
                    <p class="mt-0.5 line-clamp-1 text-xs text-muted-foreground">{{ $card['bio'] }}</p>
                @endif
            </div>
        </a>

        @auth
            @if(auth()->user()->isNot($connection))
                <x-follow-button :status="$authFollowings[$connection->id] ?? null" :user-id="$connection->id"
                    type="label" onclick="follow(this)"
                    class="shrink-0 rounded-full px-3 py-1 font-mono text-[11px] font-medium" />
            @endif
        @endauth
    </div>
@empty
    <div class="flex flex-col items-center justify-center gap-2 py-16 text-center">
        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-secondary text-muted-foreground">
            <i class="fas fa-users" aria-hidden="true"></i>
        </span>
        <p class="text-sm text-muted-foreground">{{ $tab->emptyMessage() }}</p>
    </div>
@endforelse
