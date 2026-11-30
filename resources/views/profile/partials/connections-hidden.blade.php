<div class="flex flex-col items-center justify-center gap-3 py-16 text-center">
    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-secondary text-muted-foreground">
        <i class="fas fa-lock" aria-hidden="true"></i>
    </span>

    @if($reason === \App\Services\User\FollowingListService::HIDDEN_PRIVATE_PROFILE)
        <p class="font-display text-base font-semibold text-foreground">This account's connections are private.</p>
        <p class="max-w-xs text-sm text-muted-foreground">
            Follow {{ '@' . $user->username }} to see who they follow and who follows them.
        </p>
    @else
        <p class="font-display text-base font-semibold text-foreground">Following list is currently hidden.</p>
        <p class="max-w-xs text-sm text-muted-foreground">
            {{ '@' . $user->username }} has chosen not to share who they follow.
        </p>
    @endif
</div>
