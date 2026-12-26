import { request } from './components/fetch';

const LIKE_ANIMATION = 'animate-pop';
const LIKED_CLASSES = ['fas', 'text-primary'];
const UNLIKED_CLASSES = ['far'];

const animateLike = (icon) => {
  icon.classList.remove(LIKE_ANIMATION);
  void icon.offsetWidth;
  icon.classList.add(LIKE_ANIMATION);
  icon.addEventListener('animationend', () => icon.classList.remove(LIKE_ANIMATION), {
    once: true,
  });
};

export const updateLikeUi = (icon, liked, count) => {
  if (liked) {
    icon.classList.remove('far', 'text-red-500');
    icon.classList.add(...LIKED_CLASSES);
    animateLike(icon);
  } else {
    icon.classList.remove(...LIKED_CLASSES, 'text-red-500');
    icon.classList.add(...UNLIKED_CLASSES);
  }

  const countSpan = document.querySelector('#likes-count');

  if (countSpan && typeof count === 'number') {
    countSpan.textContent = count;
  }
};

export const fetchLike = async (trigger) => {
  const icon = trigger?.querySelector('.like-icon');

  if (!icon) {
    return;
  }

  const postId = icon.dataset.id;
  const countSpan = document.querySelector('#likes-count');
  const currentCount = parseInt(countSpan?.textContent ?? '0', 10) || 0;

  try {
    const data = await request(`/post/${encodeURIComponent(postId)}/like`, {
      method: 'POST',
    });

    const liked = Boolean(data?.liked);
    const nextCount =
      typeof data?.likes_count === 'number'
        ? data.likes_count
        : liked
          ? currentCount + 1
          : Math.max(0, currentCount - 1);

    updateLikeUi(icon, liked, nextCount);
  } catch (error) {
    console.error(error);
  }
};

window.fetchLike = fetchLike;
