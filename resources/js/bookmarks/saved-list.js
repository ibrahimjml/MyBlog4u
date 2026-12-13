import { request } from '../components/fetch';
import { notify } from '../components/display-error';

const routes = () => window.BOOKMARK_SAVED_LIST_ROUTES;

const endpoint = (template, uuid) => template.replace('__LIST__', encodeURIComponent(uuid));

const updateButton = (button, saved, count) => {
  button.dataset.saved = saved ? '1' : '0';

  const label = button.querySelector('[data-saved-list-label]');
  const icon = button.querySelector('i');

  if (label) {
    label.textContent = saved ? 'Saved' : 'Save list';
  }

  if (icon) {
    icon.classList.toggle('fas', saved);
    icon.classList.toggle('far', !saved);
  }

  const counter = document.querySelector('[data-saved-list-count]');

  if (counter && count !== undefined && count !== null) {
    counter.textContent = Number(count).toLocaleString();
  }
};

const toggle = async (button) => {
  const currentRoutes = routes();

  if (!currentRoutes) {
    return;
  }

  const uuid = button.dataset.listUuid;
  const saved = button.dataset.saved === '1';

  button.disabled = true;

  try {
    const data = await request(
      endpoint(saved ? currentRoutes.unsave : currentRoutes.save, uuid),
      { method: saved ? 'DELETE' : 'POST' },
    );

    updateButton(button, !saved, data?.savers_count);
    notify('success', saved ? 'List removed' : 'List saved');
  } catch (error) {
    notify('error', error.message || 'Unable to update this list.');
  } finally {
    button.disabled = false;
  }
};

const boot = () => {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-saved-list-toggle]');

    if (!button) {
      return;
    }

    event.preventDefault();
    toggle(button);
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}
