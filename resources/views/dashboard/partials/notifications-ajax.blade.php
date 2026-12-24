@forelse ($notifications as $notification)
    @include('components.notification', ['notification' => $notification])
@empty
    <li class="flex flex-col items-center justify-center gap-3 px-6 py-14 text-center">
        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-secondary text-muted-foreground">
            <i class="fas fa-bell-slash text-sm" aria-hidden="true"></i>
        </span>
        <div>
            <p class="font-display text-base font-semibold text-foreground">No notifications found</p>
            <p class="mt-1 text-sm text-muted-foreground">When something happens, it will appear here.</p>
        </div>
    </li>
@endforelse
