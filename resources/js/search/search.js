import { createSearchUi } from './ui';
import { getRecent, clearRecent } from './get-recent';
import { fetchSearch } from './fetch-search';
import { createSearchLog } from './create-search-log';

const DEBOUNCE_MS = 300;
const LOG_DELAY_MS = 500;
const MIN_QUERY_LENGTH = 2;

/**
 * Initialize the search modal, suggestions, and logging behaviour.
 */
const initSearch = () => {
  const modal = document.getElementById('search-list-container');

  if (!modal) return;

  const ui = createSearchUi(modal);

  if (!ui) return;

  const endpoints = {
    search: ui.form.action,
    suggestions: modal.dataset.suggestionsUrl,
    log: modal.dataset.logUrl,
    clear: modal.dataset.clearUrl,
  };

  const isAuthenticated = modal.dataset.authenticated === '1';

  let timer;
  let logTimer;
  let controller;
  let recentController;
  let currentType = 'all';
  let lastSearch = { query: '', type: 'all', counts: {} };

  const logged = new Set();

  /**
   * Build the active scope query param, or null for the "all" tab.
   */
  const scopeParam = () => (currentType === 'all' ? null : currentType);

  /**
   * Build the dedupe key for the last completed search.
   */
  const logKey = () => `${lastSearch.type}:${lastSearch.query}`;

  /**
   * Fetch and render recent searches, showing a loading state first.
   */
  const loadRecent = async () => {
    ui.showRecentLoading();

    recentController?.abort();
    recentController = new AbortController();

    try {
      const recent = await getRecent({
        isAuthenticated,
        suggestionsUrl: endpoints.suggestions,
        scope: scopeParam(),
        signal: recentController.signal,
      });

      ui.renderRecent(recent);
    } catch (error) {
      if (error.name === 'AbortError') return;

      ui.renderRecent([]);
    }
  };

  /**
   * Toggle the recent suggestions section open or closed.
   */
  const toggleRecent = () => {
    if (ui.isRecentOpen()) {
      ui.setRecentOpen(false);
      return;
    }

    loadRecent();
  };

  /**
   * Open the search modal and show recent searches when the input is empty.
   */
  const openSearch = () => {
    ui.openModal();

    // if (!ui.input.value.trim()) {
    //   loadRecent();
    // }
  };

  /**
   * Close the search modal and reset the search state.
   */
  const closeSearch = () => {
    window.clearTimeout(logTimer);
    window.clearTimeout(timer);
    controller?.abort();
    recentController?.abort();

    ui.closeModal();
    ui.reset();
  };

  /**
   * Persist the last completed search when it has not been logged yet.
   */
  const logCurrentSearch = () => {
    if (!lastSearch.query || logged.has(logKey())) return;

    createSearchLog({
      isAuthenticated,
      logUrl: endpoints.log,
      search: lastSearch,
    })
      .then(() => logged.add(logKey()))
      .catch(() => {});
  };

  /**
   * Debounce logging until the user pauses on a completed search.
   */
  const scheduleLog = () => {
    window.clearTimeout(logTimer);
    logTimer = window.setTimeout(() => {
      if (!lastSearch.query || ui.input.value.trim() !== lastSearch.query) return;

      logCurrentSearch();
    }, LOG_DELAY_MS);
  };

  /**
   * Execute the AJAX search request for the current query and tab.
   */
  const runSearch = async () => {
    const query = ui.input.value.trim();

    if (query.length < MIN_QUERY_LENGTH) {
      controller?.abort();
      ui.showDefaultState();

      // if (query.length === 0) {
      //   loadRecent();
      // }

      return;
    }

    window.clearTimeout(logTimer);
    controller?.abort();
    controller = new AbortController();
    ui.renderLoading();

    try {
      const data = await fetchSearch({
        url: endpoints.search,
        query,
        type: currentType,
        signal: controller.signal,
      });

      ui.renderResults(data.html);
      lastSearch = { query, type: currentType, counts: data.counts || {} };
      scheduleLog();
    } catch (error) {
      if (error.name === 'AbortError') return;

      ui.renderError('Unable to load search results. Please try again.');
    }
  };

  /**
   * Clear recent searches for the current scope and reload the list.
   */
  const handleClearRecent = async () => {
    try {
      await clearRecent({
        isAuthenticated,
        clearUrl: endpoints.clear,
        scope: scopeParam(),
      });

      await loadRecent();
    } catch (error) {
      /* ignore */
    }
  };

  /**
   * Handle a query change from the search input.
   */
  const handleInput = () => {
    window.clearTimeout(timer);
    window.clearTimeout(logTimer);

    const query = ui.input.value.trim();

    if (query.startsWith('/')) {
      controller?.abort();
      ui.closeRecent();
      ui.showDefaultState();
      ui.filterActions(query.slice(1));
      return;
    }

    ui.resetActionFilter();

    if (query.length === 0) {
      controller?.abort();
      ui.showDefaultState();
      // loadRecent();
      return;
    }

    if (query.length < MIN_QUERY_LENGTH) {
      controller?.abort();
      ui.closeRecent();
      ui.showDefaultState();
      return;
    }

    timer = window.setTimeout(() => runSearch(), DEBOUNCE_MS);
  };

  document.querySelectorAll('.search-button').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      openSearch();
    });
  });

  modal.querySelector('[data-search-close]')?.addEventListener('click', closeSearch);
  modal.querySelector('[data-search-toggle-recent]')?.addEventListener('click', toggleRecent);

  ui.suggestionsBox?.addEventListener('click', (event) => {
    if (event.target.closest('[data-search-clear-recent]')) {
      handleClearRecent();
      return;
    }

    const option = event.target.closest('[data-query]');
    if (!option) return;

    ui.input.value = option.dataset.query;
    ui.closeRecent();
    runSearch();
  });

  ui.results.addEventListener('click', (event) => {
    const tab = event.target.closest('.search-type-tab');
    if (!tab) return;

    currentType = tab.dataset.type || 'all';
    runSearch();
  });

  modal.addEventListener('click', (event) => {
    if (event.target.closest('[data-search-link]')) {
      logCurrentSearch();
      closeSearch();
      return;
    }

    if (event.target === modal) {
      closeSearch();
    }
  });

  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      openSearch();
    }

    if (event.key === 'Escape') {
      closeSearch();
    }
  });

  ui.input.addEventListener('input', handleInput);

  // ui.input.addEventListener('focus', () => {
  //   if (!ui.input.value.trim() && !ui.isRecentOpen()) {
  //     loadRecent();
  //   }
  // });

  ui.form.addEventListener('submit', (event) => {
    event.preventDefault();
    window.clearTimeout(timer);

    if (ui.input.value.trim().startsWith('/')) return;

    runSearch();
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initSearch);
} else {
  initSearch();
}
