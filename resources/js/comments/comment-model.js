import { revealComment } from './reveal-comment-hash';

const DRAWER_TRANSITION_MS = 300;
const REVEAL_DELAY_MS = 1000;

export const initCommentModel = () => {
  const openButton = document.getElementById('openModel');
  const closeButton = document.getElementById('closeModel');
  const commentModel = document.getElementById('commentModel');
  const bgmodel = document.getElementById('bgmodel');
  const overlay = document.getElementById('commentModelOverlay');

  if (!commentModel || !bgmodel) return;

  const openDrawer = () => {
    document.body.classList.add('no-scroll');

    bgmodel.classList.remove('hidden');

    requestAnimationFrame(() => {
      bgmodel.classList.add('opacity-100');
      bgmodel.classList.remove('opacity-0');

      commentModel.classList.remove('translate-x-full');
      commentModel.classList.add('translate-x-0');
    });
  };

  const closeDrawer = () => {
    document.body.classList.remove('no-scroll');

    bgmodel.classList.remove('opacity-100');
    bgmodel.classList.add('opacity-0');

    commentModel.classList.remove('translate-x-0');
    commentModel.classList.add('translate-x-full');

    setTimeout(() => {
      bgmodel.classList.add('hidden');
    }, DRAWER_TRANSITION_MS);
  };

  const openCommentModal = (hash = window.location.hash) => {
    openDrawer();

    if (hash) {
      setTimeout(() => revealComment(hash), REVEAL_DELAY_MS);
    }
  };

  if (openButton) {
    openButton.addEventListener('click', () => openCommentModal(''));
  }

  if (closeButton) {
    closeButton.addEventListener('click', closeDrawer);
  }

  if (overlay) {
    overlay.addEventListener('click', closeDrawer);
  }

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !bgmodel.classList.contains('hidden')) {
      closeDrawer();
    }
  });

  window.addEventListener('open-comment-modal', (event) => {
    openCommentModal(event.detail?.hash ?? window.location.hash);
  });

  window.addEventListener('hashchange', () => {
    const hash = window.location.hash;

    if (hash.startsWith('#comment-')) {
      openCommentModal(hash);
    }
  });

  if (window.location.hash.startsWith('#comment-')) {
    openCommentModal();
  } else if (sessionStorage.getItem('showCommentModal') === 'true') {
    sessionStorage.removeItem('showCommentModal');
    openCommentModal();
  }
};
