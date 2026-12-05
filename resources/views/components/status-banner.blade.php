@if ($banner)
    <div class="border-b border-primary/20 bg-primary/10 px-4 py-3 text-sm">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-center gap-x-2 gap-y-1 text-center">
            <span class="inline-flex items-center gap-2 font-mono text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
                <i class="fas {{ $banner['icon'] }}" aria-hidden="true"></i> {{ $banner['label'] }}
            </span>

            <span class="text-muted-foreground">
                {{ $banner['message'] }}

                @if ($post->status === \App\Enums\PostStatus::SCHEDULED)
                    @if ($post->scheduled_at)
                        <time data-datetime-utc="{{ $post->scheduled_at->toIso8601String() }}">
                            {{ user_timezone()->fromApp($post->scheduled_at)->format('M j, Y H:i') }}
                        </time>
                    @else
                        the scheduled date
                    @endif
                    .
                @endif
            </span>

            <a href="{{ ($banner['linkRoute'])() }}"
               class="font-semibold text-primary underline underline-offset-4 hover:opacity-80">
                {{ $banner['linkText'] }}
            </a>
        </div>
    </div>
@endif