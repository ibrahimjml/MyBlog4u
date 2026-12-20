const TRANSITION_MS = 300;
const ZOOM_MS = 300;

/**
 * Create the search UI controller bound to the search modal.
 *
 * @param {HTMLElement} modal
 */
export const createSearchUi = (modal) => {
  const form = document.getElementById('search-form');
  const input = document.getElementById('search-input');
  const defaultState = document.getElementById('search-default-state');
  const results = document.getElementById('search-results');
  const suggestionsBox = document.getElementById('search-suggestions');
  const recentSection = document.getElementById('search-recent-section');
  const recentList = document.getElementById('search-recent-list');
  const recentLoading = document.getElementById('search-recent-loading');
  const recentEmpty = document.getElementById('search-recent-empty');
  const actionsEmpty = document.getElementById('search-actions-empty');
  const panel = modal.querySelector('[data-search-panel]');
  const toggleRecentButton = modal.querySelector('[data-search-toggle-recent]');
  const toggleRecentLabel = modal.querySelector('[data-search-recent-label]');

  if (!form || !input || !defaultState || !results) return null;

  let recentOpen = false;
  let closeTimer;

  /**
   * Sync the recent section height to its content for the scroll-height animation.
   */
  const syncRecentHeight = () => {
    if (!recentOpen || !recentSection) return;

    recentSection.style.maxHeight = `${recentSection.scrollHeight}px`;
  };

  /**
   * Update the recent toggle button state and label.
   */
  const syncToggleButton = () => {
    toggleRecentButton?.setAttribute('aria-expanded', String(recentOpen));

    if (toggleRecentLabel) {
      toggleRecentLabel.textContent = recentOpen ? 'Hide recent' : 'Recent';
    }
  };

  /**
   * Open or close the recent section with a scroll-height animation.
   *
   * @param {boolean} open
   */
  const setRecentOpen = (open) => {
    if (!suggestionsBox || !recentSection) return;

    recentOpen = open;
    syncToggleButton();

    if (open) {
      suggestionsBox.classList.remove('hidden');
      recentSection.style.maxHeight = '0px';

      requestAnimationFrame(() => {
        recentSection.style.maxHeight = `${recentSection.scrollHeight}px`;
      });

      return;
    }

    recentSection.style.maxHeight = `${recentSection.scrollHeight}px`;

    requestAnimationFrame(() => {
      recentSection.style.maxHeight = '0px';
    });

    window.setTimeout(() => {
      if (!recentOpen) suggestionsBox.classList.add('hidden');
    }, TRANSITION_MS);
  };

  /**
   * Immediately close and hide the recent section.
   */
  const closeRecent = () => {
    recentOpen = false;
    syncToggleButton();

    if (!suggestionsBox || !recentSection) return;

    suggestionsBox.classList.add('hidden');
    recentSection.style.maxHeight = '0px';
  };

  /**
   * Show the recent section loading state.
   */
  const showRecentLoading = () => {
    recentLoading?.classList.remove('hidden');
    recentEmpty?.classList.add('hidden');

    if (recentList) recentList.innerHTML = '';

    setRecentOpen(true);
    syncRecentHeight();
  };

  /**
   * Fill the recent list with clickable query buttons.
   *
   * @param {string[]} queries
   */
  const fillRecentList = (queries) => {
    if (!recentList) return;

    recentList.innerHTML = '';

    queries.forEach((query) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'search-list-item';
      button.dataset.query = query;
      button.setAttribute('role', 'option');

      const icon = document.createElement('i');
      icon.className = 'fas fa-clock';
      icon.setAttribute('aria-hidden', 'true');

      button.appendChild(icon);
      button.appendChild(document.createTextNode(query));
      recentList.appendChild(button);
    });
  };

  /**
   * Render recent searches and open the section.
   *
   * @param {string[]} queries
   */
  const renderRecent = (queries) => {
    recentLoading?.classList.add('hidden');
    fillRecentList(queries);
    recentEmpty?.classList.toggle('hidden', queries.length > 0);

    setRecentOpen(true);
    syncRecentHeight();
  };

  /**
   * Show the default suggestions state and hide results.
   */
  const showDefaultState = () => {
    defaultState.classList.remove('hidden');
    results.classList.add('hidden');
    results.innerHTML = '';
  };

  /**
   * Show the loading state while a search request is in flight.
   */
  const renderLoading = () => {
    defaultState.classList.add('hidden');
    closeRecent();
    results.classList.remove('hidden');
    results.innerHTML =
      '<div class="px-3 py-8 text-center font-mono text-xs text-muted-foreground"><i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Searching...</div>';
  };

  /**
   * Render an error message inside the results panel.
   *
   * @param {string} message
   */
  const renderError = (message) => {
    defaultState.classList.add('hidden');
    closeRecent();
    results.classList.remove('hidden');
    results.innerHTML = '';

    const box = document.createElement('div');
    box.className = 'px-3 py-8 text-center font-mono text-xs text-destructive';
    box.textContent = message;
    results.appendChild(box);
  };

  /**
   * Render returned search result HTML.
   *
   * @param {string} html
   */
  const renderResults = (html) => {
    results.innerHTML = html;
  };

  /**
   * Filter the actions list by a search term and show only actions.
   *
   * @param {string} term
   */
  const filterActions = (term) => {
    const normalized = term.trim().toLowerCase();

    defaultState.querySelectorAll('[data-search-section]').forEach((section) => {
      const isActions = section.dataset.searchSection === 'actions';
      section.classList.toggle('hidden', !isActions);
    });

    defaultState.querySelectorAll('[data-search-divider]').forEach((divider) => {
      divider.classList.add('hidden');
    });

    let visible = 0;

    defaultState.querySelectorAll('[data-action-item]').forEach((item) => {
      const matches = !normalized || item.dataset.actionLabel.includes(normalized);
      item.classList.toggle('hidden', !matches);

      if (matches) visible += 1;
    });

    actionsEmpty?.classList.toggle('hidden', visible > 0);
  };

  /**
   * Restore the default page/other/action sections after action filtering.
   */
  const resetActionFilter = () => {
    defaultState.querySelectorAll('[data-search-section], [data-search-divider]').forEach((element) => {
      element.classList.remove('hidden');
    });

    defaultState.querySelectorAll('[data-action-item]').forEach((item) => {
      item.classList.remove('hidden');
    });

    actionsEmpty?.classList.add('hidden');
  };

  /**
   * Open the search modal with a zoom-in effect.
   */
  const openModal = () => {
    window.clearTimeout(closeTimer);
    modal.classList.remove('hidden');

    void modal.offsetWidth;

    modal.classList.remove('opacity-0');
    modal.classList.add('opacity-100');
    panel?.classList.remove('scale-95', 'opacity-0');
    panel?.classList.add('scale-100', 'opacity-100');
    document.documentElement.classList.add('no-scroll');

    requestAnimationFrame(() => input.focus());
  };

  /**
   * Close the search modal with a zoom-out effect.
   */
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

  /**
   * Reset the modal UI to the default state.
   */
  const reset = () => {
    input.value = '';
    showDefaultState();
    closeRecent();
    resetActionFilter();
  };

  return {
    form,
    input,
    defaultState,
    results,
    suggestionsBox,
    showDefaultState,
    renderLoading,
    renderError,
    renderResults,
    showRecentLoading,
    renderRecent,
    setRecentOpen,
    closeRecent,
    isRecentOpen: () => recentOpen,
    filterActions,
    resetActionFilter,
    openModal,
    closeModal,
    reset,
  };
};
