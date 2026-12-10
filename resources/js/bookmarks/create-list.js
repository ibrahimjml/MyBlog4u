import { request } from '../components/fetch';
import { notify } from '../components/display-error';

let modal = null;
let form = null;
let errorBox = null;

const openLayer = (element) => {
  if (!element) return;
  element.classList.remove('hidden');
  element.classList.add('flex');
};

const closeLayer = (element) => {
  if (!element) return;
  element.classList.add('hidden');
  element.classList.remove('flex');
};

const showError = (message) => {
  if (!errorBox) return;
  errorBox.textContent = message;
  errorBox.classList.remove('hidden');
};

const setDescriptionOpen = (open) => {
  const textarea = document.getElementById('newListDescription');
  const toggle = document.getElementById('toggleListDescription');

  if (!textarea || !toggle) return;

  textarea.classList.toggle('hidden', !open);
  toggle.textContent = open ? '- Hide description' : '+ Add description';

  if (open) {
    textarea.focus();
  }
};

const close = () => closeLayer(modal);

export function initCreateList() {
  modal = document.getElementById('createListModal');
  form = document.getElementById('createListForm');
  errorBox = document.getElementById('createListError');

  if (!modal || !form) {
    return;
  }

  document.getElementById('openCreateListModal')?.addEventListener('click', () => {
    errorBox?.classList.add('hidden');
    openLayer(modal);
  });

  document.querySelectorAll('[data-create-list-close]').forEach((button) => {
    button.addEventListener('click', close);
  });

  document.getElementById('toggleListDescription')?.addEventListener('click', () => {
    const textarea = document.getElementById('newListDescription');
    setDescriptionOpen(textarea ? textarea.classList.contains('hidden') : true);
  });

  modal.addEventListener('click', (event) => {
    if (event.target === modal) {
      close();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
      close();
    }
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    errorBox?.classList.add('hidden');

    const formData = new FormData(form);
    const payload = {
      name: String(formData.get('name') || '').trim(),
      description: String(formData.get('description') || '').trim() || null,
      is_public: formData.get('is_public') ? 1 : 0,
    };

    if (!payload.name) {
      showError('Please enter a list name.');
      return;
    }

    try {
      const data = await request(window.BOOKMARK_ROUTES.store, { method: 'POST', body: payload });
      const list = data?.data ?? data;

      close();
      form.reset();
      setDescriptionOpen(false);

      document.dispatchEvent(new CustomEvent('bookmark-list:created', { detail: list }));
      notify('success', 'List created');
    } catch (error) {
      const validationError = error.data?.errors
        ? Object.values(error.data.errors)[0]?.[0]
        : null;

      showError(validationError || error.message || 'Unable to create list.');
    }
  });
}
