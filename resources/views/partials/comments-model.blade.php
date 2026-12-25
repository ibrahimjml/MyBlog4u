<div id="bgmodel" class="fixed inset-0 z-[70] hidden opacity-0 transition-opacity duration-300 ease-in-out">
  <div id="commentModelOverlay" class="absolute inset-0 bg-foreground/50 backdrop-blur-sm"></div>

  <div id="commentModel"
    class="relative ml-auto flex h-full w-full max-w-md translate-x-full flex-col overflow-hidden border-l border-border bg-background shadow-2xl transition-transform duration-300 ease-in-out">
    <header class="flex shrink-0 items-start justify-between gap-4 border-b border-border px-5 py-4">
      <div>
        <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-muted-foreground">Discussion</p>
        <h2 class="mt-1 font-display text-xl font-semibold text-foreground">
          Comments
          <span id="comment-count-number" data-count="{{ $post->totalcomments_count }}"
            class="font-mono text-sm font-normal text-muted-foreground">{{ '(' . $post->totalcomments_count . ')' }}</span>
        </h2>
      </div>

      <button id="closeModel" type="button" title="Close comments"
        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
        <i class="fas fa-times"></i>
      </button>
    </header>

    <div class="flex-1 overflow-y-auto overscroll-contain px-5 py-5">
      <div class="rounded-2xl border border-border bg-card p-4">
        @include('comments.partials.comment_form', ['post' => $post])
      </div>

      <div id="comments-container" class="mt-6 space-y-4">
        @include('comments.comments', ['comments' => $comments])
      </div>

      <x-load-more 
          button-id="load-more-comments" 
          container="comments-container"
          :route="route('posts.comments.load', $post)" 
          page-name="comments_page"
          :current-page="$comments->currentPage()" 
          :has-more="$comments->hasMorePages()"
          button-text="Load More Comments" 
        />
    </div>
  </div>
</div>

<script>
  window.COMMENT_ROUTES = {
    create: @json(route('comment.create', ['post' => '__POST__'])),
    reply: @json(route('comment.reply', ['comment' => '__COMMENT__'])),
    edit: @json(route('edit.comment', ['comment' => '__COMMENT__'])),
    destroy: @json(route('delete.comment', ['comment' => '__COMMENT__'])),
    searchUsers: @json(route('comment.users.search')),
  };
</script>
