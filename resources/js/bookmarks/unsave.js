import { request } from '../components/fetch';
import { notify } from '../components/display-error';
import { checkNoSavedPosts } from './get-saved-post';

/**
 * Remove a post from the guest session bookmarks page.
 */
export async function unsavePost(postId) {
  try {
    const data = await request('/saved-post', {
      method: 'POST',
      body: { post_id: postId },
    });

    if (data?.status !== 'removed') {
      return;
    }

    document.getElementById('post-' + postId)?.remove();
    checkNoSavedPosts();
    notify('success', 'Bookmark removed');
  } catch (error) {
    notify('error', 'Unable to remove bookmark.');
  }
}
