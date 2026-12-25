let highlightTimer = null;

export const revealComment = (hash) => {
  if (!hash || !hash.startsWith('#comment-')) return;

  const target = document.querySelector(hash);

  if (!target) return;

  let parent = target.parentElement;

  while (parent) {
    if (
      (parent.classList.contains('reply-content') ||
        parent.classList.contains('nested-replies')) &&
      parent.classList.contains('hidden')
    ) {
      parent.classList.remove('hidden');
    }

    parent = parent.parentElement;
  }

  target.scrollIntoView({ behavior: 'smooth', block: 'start' });

  clearTimeout(highlightTimer);
  target.classList.add('highlight');
  highlightTimer = setTimeout(() => target.classList.remove('highlight'), 1000);
};
