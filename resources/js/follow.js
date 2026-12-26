import { request } from './components/fetch';

const LABEL_RESET = ['bg-gray-200', 'bg-gray-600', 'bg-yellow-500', 'text-black', 'text-white'];
const LABEL_STATES = {
  accepted: { text: 'Following', classes: ['bg-gray-200', 'text-black'] },
  pending: { text: 'Requested', classes: ['bg-yellow-500', 'text-white'] },
  none: { text: 'Follow', classes: ['bg-gray-600', 'text-white'] },
};

const MENU_RESET = ['text-primary', 'text-muted-foreground', 'text-destructive'];
const MENU_STATES = {
  accepted: { text: 'Unfollow', classes: ['text-destructive'] },
  pending: { text: 'Requested', classes: ['text-muted-foreground'] },
  none: { text: 'Follow', classes: ['text-primary'] },
};

const ICON_CLASSES = ['fa-check', 'fa-hourglass-half', 'fa-plus'];
const ICON_STATES = {
  accepted: 'fa-check',
  pending: 'fa-hourglass-half',
  none: 'fa-plus',
};

const FOLLOWS_RESET = ['bg-green-500', 'bg-yellow-500', 'bg-gray-500'];
const FOLLOWS_STATES = {
  accepted: ['bg-green-500'],
  pending: ['bg-yellow-500'],
  none: ['bg-gray-500'],
};

const ICON_ACCENT_RESET = ['bg-primary', 'bg-accent', 'bg-muted'];
const ICON_ACCENT_STATES = {
  accepted: ['bg-primary'],
  pending: ['bg-accent'],
  none: ['bg-muted'],
};

const ICON_PLAIN_RESET = ['bg-primary', 'bg-accent', 'bg-muted', 'bg-foreground'];
const ICON_PLAIN_STATES = {
  accepted: ['bg-primary'],
  pending: ['bg-accent'],
  none: ['bg-foreground'],
};

const escapeSelector = (value) =>
  window.CSS?.escape ? CSS.escape(value) : String(value).replace(/["\\]/g, '\\$&');

const stateFromStatus = (status) => {
  if (status === 1) return 'accepted';
  if (status === 0) return 'pending';
  return 'none';
};

const applyClasses = (element, reset, classes) => {
  element.classList.remove(...reset);
  element.classList.add(...classes);
};

const setIcon = (icon, state) => {
  icon.classList.remove(...ICON_CLASSES);
  icon.classList.add(ICON_STATES[state]);
};

const variantFor = (button) => {
  if (button.classList.contains('follows')) {
    return 'follows';
  }

  const icon = button.querySelector('i');

  if (icon) {
    return button.classList.contains('follow') ? 'icon-accent' : 'icon-plain';
  }

  if (button.classList.contains('text-left') || button.closest('#moremodel')) {
    return 'menu';
  }

  return 'label';
};

const applyState = (button, state) => {
  const variant = variantFor(button);

  if (variant === 'label') {
    const config = LABEL_STATES[state];
    button.textContent = config.text;
    applyClasses(button, LABEL_RESET, config.classes);
    return;
  }

  if (variant === 'menu') {
    const config = MENU_STATES[state];
    button.textContent = config.text;
    applyClasses(button, MENU_RESET, config.classes);
    return;
  }

  const icon = button.querySelector('i');

  if (icon) {
    setIcon(icon, state);
  }

  if (variant === 'follows') {
    applyClasses(button, FOLLOWS_RESET, FOLLOWS_STATES[state]);
    return;
  }

  if (variant === 'icon-accent') {
    applyClasses(button, ICON_ACCENT_RESET, ICON_ACCENT_STATES[state]);
    return;
  }

  applyClasses(button, ICON_PLAIN_RESET, ICON_PLAIN_STATES[state]);
};

const updateFollowerCount = (status) => {
  const countElement = document.querySelector('#followers-count');

  if (!countElement) {
    return;
  }

  let count = parseInt(countElement.textContent.replace(/,/g, ''), 10) || 0;

  if (status === 1) {
    count += 1;
  } else if (status === null) {
    count = Math.max(0, count - 1);
  }

  countElement.textContent = count.toLocaleString();
};

export const follow = async (button) => {
  if (!button || button.dataset.followBusy === 'true') {
    return;
  }

  const userId = button.dataset.id;

  if (!userId) {
    return;
  }

  const variant = variantFor(button);

  button.dataset.followBusy = 'true';

  try {
    const data = await request(`/user/${encodeURIComponent(userId)}/togglefollow`, {
      method: 'POST',
    });

    const state = stateFromStatus(data?.status);

    document.querySelectorAll(`button[data-id="${escapeSelector(userId)}"]`).forEach((candidate) => {
      if (variantFor(candidate) === variant) {
        applyState(candidate, state);
      }
    });

    updateFollowerCount(data?.status);
  } catch (error) {
    console.error(error);
  } finally {
    delete button.dataset.followBusy;
  }
};

window.follow = follow;
window.fetchfollow = follow;
window.follows = follow;
window.followss = follow;
