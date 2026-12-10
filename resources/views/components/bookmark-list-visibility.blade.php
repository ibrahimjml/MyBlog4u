@props(['list'])

<span data-list-visibility @class([
  'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-mono text-[10px] uppercase tracking-wide',
  'bg-secondary text-muted-foreground' => ! $list->is_public,
  'bg-primary/10 text-primary' => $list->is_public,
])>
  <i data-list-visibility-icon class="fas {{ $list->is_public ? 'fa-globe' : 'fa-lock' }} text-[10px]"
    aria-hidden="true"></i>
  <span data-list-visibility-label>{{ $list->is_public ? 'Public' : 'Private' }}</span>
</span>
