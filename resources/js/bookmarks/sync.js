import { request } from '../components/fetch';
import { notify } from '../components/display-error';
import { markSaved } from './ui';
import { initCreateList } from './create-list';

let modal = null;
let listsBox = null;
let loader = null;
let emptyState = null;

let current = { slug: null, id: 0 };

const routes = () => window.BOOKMARK_ROUTES;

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

const close = () => {
  closeLayer(modal);
  document.body.classList.remove('no-scroll');
};

const normalizeLists = (data) => {
  if (Array.isArray(data?.data)) return data.data;
  if (Array.isArray(data)) return data;
  return [];
};

const renderLists = (lists) => {
  if (!listsBox) return;

  listsBox.innerHTML = '';

  if (!lists.length) {
    emptyState?.classList.remove('hidden');
    listsBox.classList.add('hidden');
    return;
  }

  emptyState?.classList.add('hidden');
  listsBox.classList.remove('hidden');

  lists.forEach((list) => {
    const label = document.createElement('label');
    label.className = 'flex cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-foreground transition-colors hover:bg-secondary';

    const checkbox = document.createElement('input');
    checkbox.type = 'checkbox';
    checkbox.className = 'bookmark-list-checkbox h-4 w-4 rounded border-border text-primary focus:ring-ring';
    checkbox.value = String(list.uuid);
    checkbox.checked = Boolean(list.contains_post);

    const name = document.createElement('span');
    name.className = 'min-w-0 flex-1 truncate';
    name.textContent = list.name;

    const visibility = document.createElement('i');
    visibility.className = 'fas ' + (list.is_public ? 'fa-globe' : 'fa-lock') + ' text-[11px] text-muted-foreground';
    visibility.title = list.is_public ? 'Public list' : 'Private list';

    label.append(checkbox, name, visibility);
    listsBox.appendChild(label);
  });
};

const selectedListUuids = () => Array.from(
  listsBox?.querySelectorAll('.bookmark-list-checkbox:checked') || []
).map((checkbox) => checkbox.value);

const loadLists = async () => {
  const data = await request(
    routes().index + '?post=' + encodeURIComponent(current.slug),
    { method: 'GET' }
  );

  renderLists(normalizeLists(data));
};

const syncPost = async () => {
  const listUuids = selectedListUuids();

  await request(routes().sync, {
    method: 'POST',
    body: { post: current.slug, list_uuids: listUuids },
  });

  markSaved(current.id, listUuids.length > 0);
};

export async function openSaveModal(trigger, postSlug) {
  if (!modal || !listsBox || !routes()) return;

  current = {
    slug: postSlug,
    id: Number(trigger?.dataset?.saveTrigger || 0),
  };

  openLayer(modal);
  document.body.classList.add('no-scroll');

  loader?.classList.remove('hidden');
  listsBox.classList.add('hidden');
  emptyState?.classList.add('hidden');

  try {
    await request(routes().saveDefault, {
      method: 'POST',
      body: { post: current.slug },
    });

    markSaved(current.id, true);
    await loadLists();
  } catch (error) {
    notify('error', error.message || 'Unable to load your lists.');
  } finally {
    loader?.classList.add('hidden');
  }
}

export function initSaveModal() {
  modal = document.getElementById('savePostModal');
  listsBox = document.getElementById('savePostLists');
  loader = document.getElementById('savePostLoader');
  emptyState = document.getElementById('savePostEmpty');

  if (!modal || !listsBox) {
    return;
  }

  listsBox.addEventListener('change', async (event) => {
    const checkbox = event.target.closest('.bookmark-list-checkbox');

    if (!checkbox) return;

    try {
      await syncPost();
      notify('success', checkbox.checked ? 'Saved to list' : 'Removed from list');
    } catch (error) {
      checkbox.checked = !checkbox.checked;
      notify('error', error.message || 'Unable to update list.');
    }
  });

  document.querySelectorAll('[data-save-modal-close]').forEach((button) => {
    button.addEventListener('click', close);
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

  initCreateList();

  document.addEventListener('bookmark-list:created', async (event) => {
    const list = event.detail;

    if (!list || !current.slug) {
      return;
    }

    await loadLists();

    const checkbox = listsBox.querySelector('.bookmark-list-checkbox[value="' + list.uuid + '"]');

    if (checkbox) {
      checkbox.checked = true;

      try {
        await syncPost();
      } catch (error) {
        checkbox.checked = false;
      }
    }

    markSaved(current.id, true);
  });
}
