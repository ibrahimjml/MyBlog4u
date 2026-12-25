import { notify } from '../components/display-error';
import { addComment, addReply } from './comment-repository';
import {
  errorMessage,
  updateCommentCount,
  withButtonLoading,
} from './comment-ui';

const handleAddComment = async (form) => {
  const postId = form.getAttribute('comment-form');
  const textarea = form.querySelector('textarea[name="content"]');
  const button = form.querySelector('button[type="submit"]');
  const content = textarea?.value.trim() ?? '';

  if (!content) {
    notify('error', 'please type a comment');
    return;
  }

  try {
    await withButtonLoading(button, async () => {
      const result = await addComment(postId, { content });

      if (result?.error) {
        notify('error', result.error);
        return;
      }

      if (!result?.commented) return;

      notify('success', 'Comment Added');
      textarea.value = '';

      document.getElementById('wrapper')?.insertAdjacentHTML('afterbegin', result.html);

      updateCommentCount(1);
    });
  } catch (error) {
    notify('error', errorMessage(error, 'Unable to add comment.'));
  }
};

const handleReply = async (form) => {
  const commentId = form.getAttribute('comment-id');
  const textarea = form.querySelector('textarea[name="content"]');
  const button = form.querySelector('button[type="submit"]');
  const parentInput = form.querySelector('input[name="parent_id"]');
  const content = textarea?.value.trim() ?? '';
  const parentId = parentInput?.value ?? commentId;

  if (!content) {
    notify('error', 'please type a reply');
    form.classList.add('hidden');
    return;
  }

  const wrapper =
    document.getElementById(`wrapper-${commentId}`) ??
    form.closest('.reply')?.querySelector('.nested-replies');

  try {
    await withButtonLoading(button, async () => {
      const result = await addReply(commentId, {
        content,
        parent_id: parentId,
      });

      if (result?.error) {
        notify('error', result.error);
        textarea.value = '';
        form.classList.add('hidden');
        return;
      }

      if (!result?.replied) return;

      notify('success', 'Reply added successfully');

      textarea.value = '';
      form.classList.add('hidden');
      wrapper?.classList.remove('hidden');
      wrapper?.insertAdjacentHTML('afterbegin', result.html);

      updateCommentCount(1);
    });
  } catch (error) {
    notify('error', errorMessage(error, 'Unable to add reply.'));
  }
};

export const initAddComment = () => {
  document.body.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) return;

    if (form.matches('form[comment-form]')) {
      event.preventDefault();
      handleAddComment(form);
      return;
    }

    if (form.matches('form.reply-form')) {
      event.preventDefault();
      handleReply(form);
    }
  });
};
