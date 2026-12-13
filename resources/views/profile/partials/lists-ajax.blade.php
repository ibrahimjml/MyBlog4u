@forelse ($lists as $list)
    <x-profile.list-card :list="$list" :user="$user" :is-owner="$isOwner" />
@empty
    <p class="col-span-full py-10 text-center font-display text-lg font-semibold text-muted-foreground">
        No lists yet.
    </p>
@endforelse
