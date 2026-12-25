import { notify } from '../components/display-error';
import { editComment } from './comment-repository';
import { errorMessage, withButtonLoading } from './comment-ui';

const handleEdit = async (form) => {
  const commentId = form.getAttribute('edit-comment');
  const textarea = form.querySelector('textarea[name="content"]');
  const button = form.querySelector('button[type="submit"]');
  const content = textarea?.value.trim() ?? '';
  const parentInput = form.querySelector('input[name="parent_id"]');
  const oldContent = form
    .closest('.comment, .reply')
    ?.querySelector('.comment-content');
  const payload = parentInput
    ? { content, parent_id: parentInput.value }
    : { content };

  try {
    await withButtonLoading(button, async () => {
      const result = await editComment(commentId, payload);

      if (!result?.Edited) return;

      notify('success', 'Comment updated successfully');

      if (oldContent) oldContent.textContent = content;

      form.classList.add('hidden');
    });
  } catch (error) {
    notify('error', errorMessage(error, 'Unable to update comment.'));
  }
};

export const initEditComment = () => {
  document.body.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) return;
    if (!form.matches('form[edit-comment]')) return;

    event.preventDefault();
    handleEdit(form);
  });
};
