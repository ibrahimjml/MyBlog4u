@props([
    'list',
    'user',
    'isOwner' => false,
])

@php
    $href = $isOwner
        ? route('library-list.show', $list)
        : route('profile.list', ['user' => $user->username, 'listSlug' => $list->slug]);

    $images = array_slice($list->preview_images ?? [], 0, 3);
@endphp

<a href="{{ $href }}"
    class="group flex gap-4 rounded-2xl border border-border bg-card p-5 transition-colors duration-300 hover:border-primary/40">
    <div class="flex min-w-0 flex-1 flex-col gap-3">
        <div class="flex items-center gap-2">
            <img src="{{ $user->avatar_url }}" alt="" loading="lazy"
                class="h-6 w-6 shrink-0 rounded-full object-cover">
            <small class="truncate font-mono text-[11px] text-muted-foreground">{{ $user->name }}</small>
        </div>

        <div class="min-w-0">
            <h2
                class="truncate font-display text-xl font-semibold text-foreground transition-colors group-hover:text-primary">
                {{ $list->name }}
            </h2>
            @if ($list->description)
                <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">{{ $list->description }}</p>
            @endif
        </div>

        <div
            class="mt-auto flex items-center justify-between border-t border-border pt-3 font-mono text-[11px] text-muted-foreground">
            <div class="flex items-center gap-3">
                <span>{{ number_format($list->posts_count) }} {{ Str::plural('post', $list->posts_count) }}</span>
                @if (! $list->is_public)
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-secondary px-2.5 py-1 text-[10px] uppercase tracking-wide">
                        <i class="fas fa-lock text-[10px]" aria-hidden="true"></i>
                    </span>
                @endif
            </div>

            <span class="flex items-center gap-1.5 text-primary transition-transform duration-300 group-hover:translate-x-0.5">
                Open <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
            </span>
        </div>
    </div>

    @if (! empty($images))
        <div class="flex shrink-0 items-center self-center">
            <div class="flex -space-x-4">
                @foreach ($images as $image)
                    <img src="{{ $image }}" alt="" loading="lazy"
                        class="h-16 w-16 rounded-xl border-2 border-card object-cover shadow-sm">
                @endforeach
            </div>
        </div>
    @endif
</a>
