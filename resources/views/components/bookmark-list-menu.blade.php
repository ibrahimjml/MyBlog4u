@props(['list'])

<div class="relative">
  <button type="button" data-list-menu-trigger aria-label="List options" title="List options"
    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-border bg-secondary text-muted-foreground transition-colors hover:text-primary">
    <i class="fas fa-ellipsis-v text-xs" aria-hidden="true"></i>
  </button>

  <div data-list-menu
    class="absolute right-0 top-10 z-20 hidden w-52 overflow-hidden rounded-xl border border-border bg-card py-1 text-left shadow-xl">
    <button type="button" data-list-action="toggle-visibility"
      class="flex w-full items-center gap-2.5 px-3 py-2 text-sm text-foreground transition-colors hover:bg-secondary">
      <i class="fas {{ $list->is_public ? 'fa-lock' : 'fa-globe' }} w-4 text-center text-xs text-muted-foreground"
        aria-hidden="true"></i>
      <span data-list-action-label>{{ $list->is_public ? 'Make private' : 'Make public' }}</span>
    </button>

    <button type="button" data-list-action="edit"
      class="flex w-full items-center gap-2.5 px-3 py-2 text-sm text-foreground transition-colors hover:bg-secondary">
      <i class="fas fa-pen w-4 text-center text-xs text-muted-foreground" aria-hidden="true"></i>
      Edit list
    </button>

    <button type="button" data-list-action="clear"
      class="flex w-full items-center gap-2.5 px-3 py-2 text-sm text-foreground transition-colors hover:bg-secondary">
      <i class="fas fa-eraser w-4 text-center text-xs text-muted-foreground" aria-hidden="true"></i>
      Remove all items
    </button>

    @unless ($list->isDefault())
      <button type="button" data-list-action="delete"
        class="flex w-full items-center gap-2.5 px-3 py-2 text-sm text-destructive transition-colors hover:bg-destructive/10">
        <i class="fas fa-trash w-4 text-center text-xs" aria-hidden="true"></i>
        Delete list
      </button>
    @endunless
  </div>
</div>
