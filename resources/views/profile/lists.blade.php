@php
  $isOwner = $isOwner ?? (auth()->check() && auth()->user()->is($user));
@endphp

<div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1fr)_16rem]">
  <div class="min-w-0">
    <p class="font-mono text-[11px] text-muted-foreground">~/lists</p>
    <p class="mt-1 font-display text-3xl font-bold text-foreground"><b class="font-display text-primary capitalize">{{$user->name}}</b> lists.</p>

    @if ($lists->isEmpty())
      <div class="mt-6 rounded-2xl border border-dashed border-border p-10 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-border bg-secondary">
          <i class="far fa-bookmark text-xl text-muted-foreground" aria-hidden="true"></i>
        </span>
        <p class="mt-4 font-display text-base font-semibold text-foreground">No lists yet</p>
        <p class="mt-1 text-sm text-muted-foreground">Public reading lists will show up here.</p>
      </div>
    @else
      <div id="lists-grid" class="mt-6 grid gap-4 sm:grid-cols-2">
        @include('profile.partials.lists-ajax', [
            'lists' => $lists,
            'user' => $user,
            'isOwner' => $isOwner,
        ])
      </div>

      <x-load-more
        button-id="load-more-lists"
        container="lists-grid"
        :route="route('profile.lists', $user->username)"
        page-name="lists_page"
        :current-page="$lists->currentPage()"
        :has-more="$lists->hasMorePages()"
        button-text="Load More Lists"
      />
    @endif
  </div>

  <x-profile.sidebar :user="$user" :socials="$userSocials" />
</div>
