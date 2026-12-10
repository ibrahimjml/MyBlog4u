@auth
  <div id="editBookmarkListModal" role="dialog" aria-modal="true" aria-label="Edit list"
    class="fixed inset-0 z-[95] hidden items-center justify-center bg-foreground/60 p-4 backdrop-blur-sm">
    <form id="editBookmarkListForm"
      class="relative w-full max-w-md rounded-2xl border border-border bg-background p-5 shadow-2xl">
      <header class="flex items-start justify-between gap-4">
        <div>
          <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-muted-foreground">Manage</p>
          <h2 class="mt-1 font-display text-xl font-semibold text-foreground">Edit list</h2>
        </div>
        <button type="button" data-edit-list-close title="Close"
          class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </header>

      <p id="editListDefaultHint" class="mt-2 hidden font-mono text-[11px] text-muted-foreground">
        The default reading list name cannot be changed.
      </p>

      <div class="mt-4 space-y-3">
        <input type="text" name="name" id="editListName" maxlength="100" autocomplete="off"
          placeholder="List name"
          class="w-full rounded-xl border border-border bg-background px-3 py-2.5 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus:border-primary focus:ring-2 focus:ring-ring/30 disabled:cursor-not-allowed disabled:opacity-60">

        <textarea name="description" id="editListDescription" rows="3" maxlength="500"
          placeholder="Describe this list (optional)"
          class="w-full rounded-xl border border-border bg-background px-3 py-2.5 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus:border-primary focus:ring-2 focus:ring-ring/30"></textarea>

        <label class="flex items-center justify-between gap-4 rounded-xl border border-border bg-secondary/40 px-3 py-2.5">
          <span class="flex flex-col">
            <span class="text-sm font-medium text-foreground">Public list</span>
            <span class="font-mono text-[10px] text-muted-foreground">Anyone can view this list</span>
          </span>
          <input type="checkbox" name="is_public" id="editListIsPublic" value="1"
            class="h-4 w-4 rounded border-border text-primary focus:ring-ring">
        </label>

        <p id="editListError" class="hidden font-mono text-[11px] text-destructive"></p>
      </div>

      <footer class="mt-5 flex justify-end gap-2">
        <button type="button" data-edit-list-close
          class="rounded-xl border border-border bg-card px-4 py-2 font-mono text-xs text-foreground transition-colors hover:bg-secondary">
          Cancel
        </button>
        <button type="submit"
          class="rounded-xl bg-primary px-4 py-2 font-mono text-xs font-semibold text-primary-foreground transition-opacity hover:opacity-90">
          Save changes
        </button>
      </footer>
    </form>
  </div>
@endauth
