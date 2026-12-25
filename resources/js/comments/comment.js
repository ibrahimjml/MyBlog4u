import { initAddComment } from './add-comment';
import { initCommentUi } from './comment-ui';
import { initDeleteComment } from './delete-comment';
import { initEditComment } from './edit-comment';
import { initMention } from './mention';

const initComments = () => {
  initCommentUi();
  initMention();
  initAddComment();
  initEditComment();
  initDeleteComment();
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initComments);
} else {
  initComments();
}
