import { initSaveModal, openSaveModal } from './sync';
import { save } from './save';
import { savedTo, checkNoSavedPosts } from './get-saved-post';
import { unsavePost } from './unsave';

const boot = () => {
  initSaveModal();
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}

window.openSaveModal = openSaveModal;
window.save = save;
window.savedTo = savedTo;
window.unsavedposts = unsavePost;
window.checkNoSavedPosts = checkNoSavedPosts;
