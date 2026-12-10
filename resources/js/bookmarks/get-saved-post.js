import { request } from '../components/fetch';
import { notify } from '../components/display-error';
import { markSaved } from './ui';

/**
 * Toggle a post in the browser session for guests (single post page).
 */
export async function savedTo(trigger, postId) {
  const id = Number(trigger?.dataset?.saveTrigger || postId);

  try {
    const data = await request('/saved-post', {
      method: 'POST',
      body: { post_id: postId },
    });

    const saved = data?.status === 'added';

    markSaved(id, saved);
    notify('success', saved ? 'Saved for this session. Sign in to keep it.' : 'Bookmark removed');
  } catch (error) {
    notify('error', 'Unable to save this post.');
  }
}

/**
 * Reveal the empty-state message when no saved posts remain.
 */
export function checkNoSavedPosts() {
  const savedPosts = document.querySelectorAll('.saved-post');
  const noSavedMsg = document.getElementById('noSavedMessage');

  if (savedPosts.length === 0 && noSavedMsg) {
    noSavedMsg.classList.remove('hidden');
  }
}
