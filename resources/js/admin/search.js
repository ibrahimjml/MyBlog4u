const ZOOM_MS = 300;

const initAdminSearch = () => {
  const modal = document.getElementById('admin-search-container');

  if (!modal) return;

  const panel = modal.querySelector('[data-admin-search-panel]');
  const input = document.getElementById('admin-search-input');
  const form = document.getElementById('admin-search-form');
  const empty = document.getElementById('admin-search-empty');

  if (!input || !form) return;

  let closeTimer;

  const applyFilter = (term) => {
    const query = term.trim().toLowerCase();
    let visibleItems = 0;

    modal.querySelectorAll('[data-admin-group]').forEach((group) => {
      let groupVisible = 0;

      group.querySelectorAll('[data-admin-item]').forEach((item) => {
        const label = item.dataset.adminLabel || '';
        const subItems = Array.from(item.querySelectorAll('[data-admin-subitem]'));

        if (subItems.length > 0) {
          const parentMatches = !query || label.includes(query);
          let visibleChildren = 0;

          subItems.forEach((subItem) => {
            const childLabel = subItem.dataset.adminLabel || '';
            const showChild = !query || parentMatches || childLabel.includes(query);

            subItem.classList.toggle('hidden', !showChild);

            if (showChild) visibleChildren += 1;
          });

          const showItem = !query || parentMatches || visibleChildren > 0;
          item.classList.toggle('hidden', !showItem);

          if (showItem) groupVisible += 1;
          return;
        }

        const showItem = !query || label.includes(query);
        item.classList.toggle('hidden', !showItem);

        if (showItem) groupVisible += 1;
      });

      group.classList.toggle('hidden', groupVisible === 0);
      visibleItems += groupVisible;
    });

    empty?.classList.toggle('hidden', visibleItems > 0);
  };

  const openModal = () => {
    window.clearTimeout(closeTimer);
    input.value = '';
    applyFilter('');
    modal.classList.remove('hidden');

    void modal.offsetWidth;

    modal.classList.remove('opacity-0');
    modal.classList.add('opacity-100');
    panel?.classList.remove('scale-95', 'opacity-0');
    panel?.classList.add('scale-100', 'opacity-100');
    document.documentElement.classList.add('no-scroll');

    requestAnimationFrame(() => input.focus());
  };

  const closeModal = () => {
    modal.classList.remove('opacity-100');
    modal.classList.add('opacity-0');
    panel?.classList.remove('scale-100', 'opacity-100');
    panel?.classList.add('scale-95', 'opacity-0');
    document.documentElement.classList.remove('no-scroll');

    closeTimer = window.setTimeout(() => {
      modal.classList.add('hidden');
    }, ZOOM_MS);
  };

  document.querySelectorAll('.search-button').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      openModal();
    });
  });

  modal.addEventListener('click', (event) => {
    if (event.target.closest('[data-admin-search-close]') || event.target === modal) {
      closeModal();
      return;
    }

    if (event.target.closest('a[data-admin-subitem], a[data-admin-item]')) {
      closeModal();
    }
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
  });

  input.addEventListener('input', () => {
    applyFilter(input.value);
  });

  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      openModal();
    }

    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
      closeModal();
    }
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initAdminSearch);
} else {
  initAdminSearch();
}
