/**
 * Shared bookmark UI helpers.
 */

/**
 * Reflect the saved/unsaved state on every trigger for a post.
 */
export function markSaved(postId, saved) {
  if (!postId) {
    return;
  }

  document.querySelectorAll('[data-save-trigger="' + postId + '"]').forEach((element) => {
    const icon = element.querySelector('i.fa-bookmark, .bookmark-icon');

    if (icon) {
      icon.classList.toggle('fas', saved);
      icon.classList.toggle('far', !saved);
      icon.classList.toggle('text-primary', saved);
    }

    const label = element.querySelector('span');

    if (label) {
      label.textContent = saved ? '\u2713' : '+';
      label.classList.toggle('text-primary', saved);
      label.classList.toggle('text-muted-foreground', !saved);
    }

    element.classList.toggle('text-primary', saved);
    element.classList.toggle('text-muted-foreground', !saved);
  });
}
