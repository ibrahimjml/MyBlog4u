@auth
  <div id="savePostModal" role="dialog" aria-modal="true" aria-label="Save to list"
    class="fixed inset-0 z-[90] hidden items-center justify-center bg-foreground/60 p-4 backdrop-blur-sm">
    <div class="relative flex w-full max-w-md flex-col overflow-hidden rounded-2xl border border-border bg-background shadow-2xl">
      <header class="flex items-start justify-between gap-4 border-b border-border px-5 py-4">
        <div>
          <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-muted-foreground">Save to</p>
          <h2 class="mt-1 font-display text-xl font-semibold text-foreground">Your lists</h2>
        </div>
        <button type="button" data-save-modal-close title="Close"
          class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </header>

      <div class="max-h-[50vh] overflow-y-auto px-3 py-3">
        <div id="savePostLoader"
          class="flex items-center justify-center gap-2 py-10 font-mono text-xs text-muted-foreground">
          <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
          Loading your lists...
        </div>

        <div id="savePostLists" class="hidden space-y-1"></div>

        <div id="savePostEmpty" class="hidden rounded-xl border border-dashed border-border px-4 py-10 text-center">
          <p class="font-display text-sm font-semibold text-foreground">No lists yet</p>
          <p class="mt-1 font-mono text-[11px] text-muted-foreground">Create a list to organize your saved posts.</p>
        </div>
      </div>

      <footer class="border-t border-border px-3 py-3">
        <button type="button" id="openCreateListModal"
          class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-secondary">
          <span class="flex h-8 w-8 items-center justify-center rounded-full border border-border bg-secondary text-primary">
            <i class="fas fa-plus text-xs" aria-hidden="true"></i>
          </span>
          Create new list
        </button>
      </footer>
    </div>
  </div>

  <div id="createListModal" role="dialog" aria-modal="true" aria-label="Create new list"
    class="fixed inset-0 z-[95] hidden items-center justify-center bg-foreground/60 p-4 backdrop-blur-sm">
    <form id="createListForm"
      class="relative w-full max-w-md rounded-2xl border border-border bg-background p-5 shadow-2xl">
      <header class="flex items-start justify-between gap-4">
        <div>
          <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-muted-foreground">Organize</p>
          <h2 class="mt-1 font-display text-xl font-semibold text-foreground">Create new list</h2>
        </div>
        <button type="button" data-create-list-close title="Close"
          class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </header>

      <div class="mt-4 space-y-3">
        <input type="text" name="name" id="newListName" required maxlength="100" autocomplete="off"
          placeholder="List name"
          class="w-full rounded-xl border border-border bg-background px-3 py-2.5 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus:border-primary focus:ring-2 focus:ring-ring/30">

        <button type="button" id="toggleListDescription"
          class="font-mono text-[11px] text-primary transition-opacity hover:opacity-80">
          + Add description
        </button>

        <textarea name="description" id="newListDescription" rows="3" maxlength="500"
          placeholder="Describe this list (optional)"
          class="hidden w-full rounded-xl border border-border bg-background px-3 py-2.5 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus:border-primary focus:ring-2 focus:ring-ring/30"></textarea>

        <label class="flex items-center justify-between gap-4 rounded-xl border border-border bg-secondary/40 px-3 py-2.5">
          <span class="flex flex-col">
            <span class="text-sm font-medium text-foreground">Public list</span>
            <span class="font-mono text-[10px] text-muted-foreground">Anyone can view this list</span>
          </span>
          <input type="checkbox" name="is_public" id="newListIsPublic" value="1"
            class="h-4 w-4 rounded border-border text-primary focus:ring-ring">
        </label>

        <p id="createListError" class="hidden font-mono text-[11px] text-destructive"></p>
      </div>

      <footer class="mt-5 flex justify-end gap-2">
        <button type="button" data-create-list-close
          class="rounded-xl border border-border bg-card px-4 py-2 font-mono text-xs text-foreground transition-colors hover:bg-secondary">
          Cancel
        </button>
        <button type="submit"
          class="rounded-xl bg-primary px-4 py-2 font-mono text-xs font-semibold text-primary-foreground transition-opacity hover:opacity-90">
          Create list
        </button>
      </footer>
    </form>
  </div>

  <script>
    window.BOOKMARK_ROUTES = {
      index: @json(route('bookmark-lists.index')),
      store: @json(route('bookmark-lists.store')),
      save: @json(route('saved-post')),
      sync: @json(route('bookmark-lists.sync')),
    };

    window.BOOKMARK_SAVED_LIST_ROUTES = {
      save: @json(route('user-list.save', ['listUuid' => '__LIST__'])),
      unsave: @json(route('user-list.unsave', ['listUuid' => '__LIST__'])),
    };

    window.BOOKMARK_LIBRARY_ROUTES = {
      update: @json(route('library-list.update', ['list' => '__LIST__'])),
      destroy: @json(route('library-list.destroy', ['list' => '__LIST__'])),
      clear: @json(route('library-list.clear', ['list' => '__LIST__'])),
      removePost: @json(route('library-list.posts.remove', ['list' => '__LIST__', 'post' => '__POST__'])),
      note: @json(route('library-list.posts.note', ['list' => '__LIST__', 'post' => '__POST__'])),
    };
  </script>
@endauth
