import { notify } from '../components/display-error';
import { deleteComment } from './comment-repository';
import {
  errorMessage,
  updateCommentCount,
  withButtonLoading,
} from './comment-ui';

const handleDelete = async (form) => {
  const commentId = form.getAttribute('delete-comment');
  const button = form.querySelector('button[type="submit"]');

  try {
    await withButtonLoading(button, async () => {
      const result = await deleteComment(commentId);

      if (!result?.deleted) return;

      notify('success', 'Comment deleted successfully');

      const parentComment = form.closest('.reply') ?? form.closest('.comment');

      if (parentComment) {
        parentComment.remove();
        updateCommentCount(-1);
      }
    });
  } catch (error) {
    notify('error', errorMessage(error, 'Unable to delete comment.'));
  }
};

export const initDeleteComment = () => {
  document.body.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) return;
    if (!form.matches('form[delete-comment]')) return;

    event.preventDefault();
    handleDelete(form);
  });
};
