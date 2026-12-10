import { request } from '../components/fetch';
import { notify } from '../components/display-error';

const route = (template, params = {}) => template
  .replace('__LIST__', encodeURIComponent(params.list ?? ''))
  .replace('__POST__', encodeURIComponent(params.post ?? ''));

const routes = () => window.BOOKMARK_LIBRARY_ROUTES;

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

const closeMenus = (except = null) => {
  document.querySelectorAll('[data-list-menu], [data-post-menu]').forEach((menu) => {
    if (menu !== except) {
      menu.classList.add('hidden');
    }
  });
};

const listCard = (element) => element.closest('[data-list-card]');

const listSlugOf = (element) => {
  const scope = element.closest('[data-library-list], [data-list-card]');
  return scope?.dataset?.listSlug ?? '';
};

const updateVisibility = (card, isPublic) => {
  if (!card) return;

  card.dataset.listPublic = isPublic ? '1' : '0';

  const badge = card.querySelector('[data-list-visibility]');
  const label = card.querySelector('[data-list-visibility-label]');
  const icon = card.querySelector('[data-list-visibility-icon]');

  if (label) label.textContent = isPublic ? 'Public' : 'Private';
  if (icon) icon.className = 'fas ' + (isPublic ? 'fa-globe' : 'fa-lock') + ' text-[10px]';

  if (badge) {
    badge.classList.toggle('bg-secondary', !isPublic);
    badge.classList.toggle('text-muted-foreground', !isPublic);
    badge.classList.toggle('bg-primary/10', isPublic);
    badge.classList.toggle('text-primary', isPublic);
  }

  const actionLabel = card.querySelector('[data-list-action="toggle-visibility"] [data-list-action-label]');

  if (actionLabel) {
    actionLabel.textContent = isPublic ? 'Make private' : 'Make public';
  }
};

const toggleVisibility = async (card) => {
  const makePublic = card.dataset.listPublic !== '1';

  try {
    const data = await request(route(routes().update, { list: card.dataset.listSlug }), {
      method: 'PATCH',
      body: { is_public: makePublic ? 1 : 0 },
    });

    const list = data?.data ?? data;

    updateVisibility(card, Boolean(list.is_public));
    notify('success', list.is_public ? 'List is now public' : 'List is now private');
  } catch (error) {
    notify('error', error.message || 'Unable to update this list.');
  }
};

const clearList = async (card) => {
  if (!window.confirm('Remove every post from this list?')) {
    return;
  }

  try {
    await request(route(routes().clear, { list: card.dataset.listSlug }), { method: 'DELETE' });
    notify('success', 'List cleared');
    window.location.reload();
  } catch (error) {
    notify('error', error.message || 'Unable to clear this list.');
  }
};

const deleteList = async (card) => {
  if (!window.confirm('Delete this list permanently?')) {
    return;
  }

  try {
    await request(route(routes().destroy, { list: card.dataset.listSlug }), { method: 'DELETE' });
    notify('success', 'List deleted');
    window.location.reload();
  } catch (error) {
    notify('error', error.message || 'Unable to delete this list.');
  }
};

const openEditModal = (card) => {
  const modal = document.getElementById('editBookmarkListModal');
  const form = document.getElementById('editBookmarkListForm');

  if (!modal || !form) return;

  const isDefault = card.dataset.listDefault === '1';
  const nameInput = document.getElementById('editListName');
  const descriptionInput = document.getElementById('editListDescription');
  const publicInput = document.getElementById('editListIsPublic');
  const defaultHint = document.getElementById('editListDefaultHint');

  form.dataset.listSlug = card.dataset.listSlug;

  if (nameInput) {
    nameInput.value = card.dataset.listName || '';
    nameInput.disabled = isDefault;
    nameInput.required = !isDefault;
  }

  if (descriptionInput) {
    descriptionInput.value = card.dataset.listDescription || '';
  }

  if (publicInput) {
    publicInput.checked = card.dataset.listPublic === '1';
  }

  defaultHint?.classList.toggle('hidden', !isDefault);

  const errorBox = document.getElementById('editListError');
  errorBox?.classList.add('hidden');

  openLayer(modal);
};

const submitEdit = async (form) => {
  const card = document.querySelector('[data-list-card][data-list-slug="' + form.dataset.listSlug + '"]');
  const nameInput = document.getElementById('editListName');
  const descriptionInput = document.getElementById('editListDescription');
  const publicInput = document.getElementById('editListIsPublic');
  const errorBox = document.getElementById('editListError');

  const payload = {
    description: descriptionInput?.value.trim() || null,
    is_public: publicInput?.checked ? 1 : 0,
  };

  if (nameInput && !nameInput.disabled) {
    payload.name = nameInput.value.trim();
  }

  try {
    const data = await request(route(routes().update, { list: form.dataset.listSlug }), {
      method: 'PATCH',
      body: payload,
    });

    const list = data?.data ?? data;

    if (card) {
      card.dataset.listName = list.name;
      card.dataset.listDescription = list.description || '';

      const nameEl = card.querySelector('[data-list-name]');
      const descriptionEl = card.querySelector('[data-list-description]');

      if (nameEl) {
        const textNode = Array.from(nameEl.childNodes).find(
          (node) => node.nodeType === Node.TEXT_NODE && node.textContent.trim() !== '',
        );

        if (textNode) {
          textNode.textContent = list.name;
        } else {
          nameEl.textContent = list.name;
        }
      }

      if (descriptionEl) descriptionEl.textContent = list.description || 'No description yet.';

      updateVisibility(card, Boolean(list.is_public));
    }

    closeLayer(document.getElementById('editBookmarkListModal'));
    notify('success', 'List updated');
  } catch (error) {
    const validationError = error.data?.errors
      ? Object.values(error.data.errors)[0]?.[0]
      : null;

    if (errorBox) {
      errorBox.textContent = validationError || error.message || 'Unable to update this list.';
      errorBox.classList.remove('hidden');
    } else {
      notify('error', validationError || 'Unable to update this list.');
    }
  }
};

const removePost = async (article) => {
  if (!window.confirm('Remove this post from the list?')) {
    return;
  }

  try {
    await request(route(routes().removePost, {
      list: listSlugOf(article),
      post: article.dataset.postSlug,
    }), { method: 'DELETE' });

    article.remove();
    notify('success', 'Post removed from list');
  } catch (error) {
    notify('error', error.message || 'Unable to remove this post.');
  }
};

const showNoteActions = (input) => {
  if (!input.dataset.original) {
    input.dataset.original = input.value;
  }

  input.closest('[data-note-editor]')?.querySelector('[data-note-actions]')?.classList.remove('hidden');
};

const hideNoteActions = (input) => {
  input.closest('[data-note-editor]')?.querySelector('[data-note-actions]')?.classList.add('hidden');
};

const cancelNote = (input) => {
  input.value = input.dataset.original || '';
  hideNoteActions(input);
};

const saveNote = async (input) => {
  const article = input.closest('[data-library-post]');

  try {
    const data = await request(route(routes().note, {
      list: listSlugOf(article),
      post: article?.dataset.postSlug,
    }), {
      method: 'PUT',
      body: { note: input.value.trim() || null },
    });

    input.dataset.original = data?.note || '';
    input.value = data?.note || '';
    hideNoteActions(input);
    notify('success', 'Note saved');
  } catch (error) {
    notify('error', error.message || 'Unable to save your note.');
  }
};

const handleClick = (event) => {
  const listMenuTrigger = event.target.closest('[data-list-menu-trigger]');

  if (listMenuTrigger) {
    event.preventDefault();
    const menu = listMenuTrigger.parentElement?.querySelector('[data-list-menu]');
    const isHidden = menu?.classList.contains('hidden');
    closeMenus(menu);
    menu?.classList.toggle('hidden', !isHidden);
    return;
  }

  const postMenuTrigger = event.target.closest('[data-post-menu-trigger]');

  if (postMenuTrigger) {
    event.preventDefault();
    const menu = postMenuTrigger.parentElement?.querySelector('[data-post-menu]');
    const isHidden = menu?.classList.contains('hidden');
    closeMenus(menu);
    menu?.classList.toggle('hidden', !isHidden);
    return;
  }

  const action = event.target.closest('[data-list-action]');

  if (action) {
    event.preventDefault();
    const card = listCard(action);

    if (!card) return;

    switch (action.dataset.listAction) {
      case 'toggle-visibility':
        toggleVisibility(card);
        break;
      case 'edit':
        openEditModal(card);
        break;
      case 'clear':
        clearList(card);
        break;
      case 'delete':
        deleteList(card);
        break;
    }

    closeMenus();
    return;
  }

  const postAction = event.target.closest('[data-post-action="remove"]');

  if (postAction) {
    event.preventDefault();
    removePost(postAction.closest('[data-library-post]'));
    closeMenus();
    return;
  }

  const postNote = event.target.closest('[data-post-action="note"]');

  if (postNote) {
    event.preventDefault();
    const input = postNote.closest('[data-library-post]')?.querySelector('[data-note-input]');

    if (input) {
      showNoteActions(input);
      input.focus();
    }

    closeMenus();
    return;
  }

  const noteSave = event.target.closest('[data-note-save]');
  const noteCancel = event.target.closest('[data-note-cancel]');

  if (noteSave || noteCancel) {
    event.preventDefault();
    const input = (noteSave || noteCancel).closest('[data-note-editor]')?.querySelector('[data-note-input]');

    if (!input) return;

    if (noteSave) {
      saveNote(input);
    } else {
      cancelNote(input);
    }

    return;
  }

  const editClose = event.target.closest('[data-edit-list-close]');

  if (editClose) {
    event.preventDefault();
    closeLayer(document.getElementById('editBookmarkListModal'));
    return;
  }

  if (event.target.id === 'editBookmarkListModal') {
    closeLayer(event.target);
    return;
  }

  if (!event.target.closest('[data-list-menu], [data-post-menu]')) {
    closeMenus();
  }
};

const boot = () => {
  if (!routes()) {
    return;
  }

  document.addEventListener('click', handleClick);

  document.addEventListener('focusin', (event) => {
    if (event.target.matches('[data-note-input]')) {
      showNoteActions(event.target);
    }
  });

  document.getElementById('editBookmarkListForm')?.addEventListener('submit', (event) => {
    event.preventDefault();
    submitEdit(event.currentTarget);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeMenus();
      closeLayer(document.getElementById('editBookmarkListModal'));
    }
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}
