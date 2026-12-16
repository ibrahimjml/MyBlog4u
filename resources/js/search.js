import { request } from './components/fetch';

const DEBOUNCE_MS = 300; // global timer debounce
const LOG_DELAY_MS = 500; // log timer
const MIN_QUERY_LENGTH = 2;
const GUEST_STORAGE_KEY = 'search.recent'; // localStorage key for guest recent searches
const RECENT_LIMIT = 10; // maximum recent queries kept per user

const initSearch = () => {
  const modal = document.getElementById('search-list-container');

  if (!modal) return;

  const form = document.getElementById('search-form');
  const input = document.getElementById('search-input');
  const defaultState = document.getElementById('search-default-state');
  const results = document.getElementById('search-results');
  const suggestionsBox = document.getElementById('search-suggestions');
  const recentSection = document.getElementById('search-recent-section');
  const recentList = document.getElementById('search-recent-list');

  if (!form || !input || !defaultState || !results) return;

  const endpoints = {
    search: form.action,
    suggestions: modal.dataset.suggestionsUrl,
    log: modal.dataset.logUrl,
    clear: modal.dataset.clearUrl,
  };

  const isAuthenticated = modal.dataset.authenticated === '1';

  let timer;
  let logTimer;
  let controller;
  let suggestionsController;
  let currentType = 'all';
  let lastSearch = { query: '', type: 'all', counts: {} };

  const logged = new Set();

  // Build the dedupe key for a query/type pair.
  const logKeyFor = (query, type) => `${type}:${query}`;

  // Build the dedupe key for the last completed search.
  const logKey = () => logKeyFor(lastSearch.query, lastSearch.type);

  // Return the scope query param for the active search tab, or null for "all".
  const scopeParam = () => (currentType === 'all' ? null : currentType);

  // Read guest recent entries from localStorage.
  const readGuestRecent = () => {
    try {
      const parsed = JSON.parse(window.localStorage.getItem(GUEST_STORAGE_KEY) || '[]');

      return Array.isArray(parsed)
        ? parsed.filter((entry) => entry && typeof entry.query === 'string')
        : [];
    } catch (error) {
      return [];
    }
  };

  // Write guest recent entries to localStorage, ignoring storage errors.
  const writeGuestRecent = (entries) => {
    try {
      window.localStorage.setItem(GUEST_STORAGE_KEY, JSON.stringify(entries));
    } catch (error) {
      /* ignore */
    }
  };

  // Save a guest search to localStorage, newest first and capped at the limit.
  const saveGuestSearch = (query, scope) => {
    const entries = readGuestRecent().filter(
      (entry) => !(entry.query === query && (entry.scope || 'all') === scope),
    );

    entries.unshift({ query, scope });
    writeGuestRecent(entries.slice(0, RECENT_LIMIT));
  };

  // Filter guest entries by scope and return unique queries, newest first.
  const filterGuestRecent = (entries, scope) => {
    const seen = new Set();

    return entries
      .filter((entry) => !scope || (entry.scope || 'all') === scope)
      .map((entry) => entry.query)
      .filter((query) => {
        if (seen.has(query)) return false;

        seen.add(query);
        return true;
      })
      .slice(0, RECENT_LIMIT);
  };

  // Clear guest recent entries from localStorage for all or one scope.
  const clearGuestRecent = (scope) => {
    if (!scope) {
      writeGuestRecent([]);
      return;
    }

    writeGuestRecent(
      readGuestRecent().filter((entry) => (entry.scope || 'all') !== scope),
    );
  };

  // Show the default suggestions state and hide results.
  const showDefaultState = () => {
    defaultState.classList.remove('hidden');
    results.classList.add('hidden');
    results.innerHTML = '';
  };

  // Hide the recent suggestions box.
  const hideSuggestions = () => suggestionsBox?.classList.add('hidden');

  // Render the loading state while a search request is in flight.
  const renderLoading = () => {
    defaultState.classList.add('hidden');
    hideSuggestions();
    results.classList.remove('hidden');
    results.innerHTML =
      '<div class="px-3 py-8 text-center font-mono text-xs text-muted-foreground"><i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i>Searching...</div>';
  };

  // Render an error message inside the results panel.
  const renderError = (message) => {
    defaultState.classList.add('hidden');
    hideSuggestions();
    results.classList.remove('hidden');
    results.innerHTML = '';

    const box = document.createElement('div');
    box.className = 'px-3 py-8 text-center font-mono text-xs text-destructive';
    box.textContent = message;
    results.appendChild(box);
  };

  // Open the search modal, focus the input, and load recent suggestions when empty.
  const openSearch = () => {
    modal.classList.remove('hidden');
    document.documentElement.classList.add('no-scroll');
    input.focus();

    if (!input.value.trim()) {
      loadSuggestions();
    }
  };

  // Close the search modal and reset the input and results.
  const closeSearch = () => {
    window.clearTimeout(logTimer);

    modal.classList.add('hidden');
    document.documentElement.classList.remove('no-scroll');
    input.value = '';
    showDefaultState();
    hideSuggestions();
  };

  // Execute the AJAX search request for the current query and tab.
  const runSearch = async () => {
    const query = input.value.trim();

    if (query.length < MIN_QUERY_LENGTH) {
      controller?.abort();
      showDefaultState();

      if (query.length === 0) {
        loadSuggestions();
      }

      return;
    }

    window.clearTimeout(logTimer);
    controller?.abort();
    controller = new AbortController();
    renderLoading();

    const url = new URL(endpoints.search, window.location.origin);
    url.searchParams.set('search', query);
    url.searchParams.set('type', currentType);

    try {
      const data = await request(url.toString(), { signal: controller.signal });

      results.innerHTML = data.html;
      lastSearch = { query, type: currentType, counts: data.counts || {} };
      scheduleLog();
    } catch (error) {
      if (error.name === 'AbortError') return;

      renderError('Unable to load search results. Please try again.');
    }
  };

  // Persist the current search to localStorage (guest) or the server (logged in).
  const logCurrentSearch = () => {
    if (!lastSearch.query || logged.has(logKey())) return;

    if (!isAuthenticated) {
      saveGuestSearch(lastSearch.query, lastSearch.type);
      logged.add(logKey());
      return;
    }

    request(endpoints.log, {
      method: 'POST',
      keepalive: true,
      body: {
        search: lastSearch.query,
        type: lastSearch.type,
        counts: lastSearch.counts,
      },
    })
      .then(() => logged.add(logKey()))
      .catch(() => {});
  };

  // Debounce logging until the user pauses on a completed search.
  const scheduleLog = () => {
    window.clearTimeout(logTimer);
    logTimer = window.setTimeout(() => {
      if (!lastSearch.query || input.value.trim() !== lastSearch.query) return;
      logCurrentSearch();
    }, LOG_DELAY_MS);
  };

  // Build and render the clickable recent-query buttons.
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

  // Show or hide the recent section and render its queries.
  const renderRecent = ({ recent = [] }) => {
    if (!suggestionsBox) return;

    const hasRecent = recent.length > 0;

    suggestionsBox.classList.toggle('hidden', !hasRecent);
    recentSection?.classList.toggle('hidden', !hasRecent);

    if (hasRecent) {
      fillRecentList(recent);
    }
  };

  // Load recent searches from localStorage (guest) or the server (logged in).
  const loadSuggestions = async () => {
    const scope = scopeParam();

    if (!isAuthenticated) {
      renderRecent({ recent: filterGuestRecent(readGuestRecent(), scope) });
      return;
    }

    if (!endpoints.suggestions) return;

    suggestionsController?.abort();
    suggestionsController = new AbortController();

    const url = new URL(endpoints.suggestions, window.location.origin);

    if (scope) {
      url.searchParams.set('model', scope);
    }

    try {
      const data = await request(url.toString(), { signal: suggestionsController.signal });
      renderRecent(data || {});
    } catch (error) {
      if (error.name === 'AbortError') return;

      hideSuggestions();
    }
  };

  // Clear recent searches from localStorage (guest) or the server (logged in).
  const clearRecent = async () => {
    const scope = scopeParam();

    if (!isAuthenticated) {
      clearGuestRecent(scope);
      await loadSuggestions();
      return;
    }

    if (!endpoints.clear) return;

    const body = {};

    if (scope) {
      body.model = scope;
    }

    try {
      await request(endpoints.clear, { method: 'DELETE', body });

      if (recentList) recentList.innerHTML = '';
      recentSection?.classList.add('hidden');

      await loadSuggestions();
    } catch (error) {
      /* ignore */
    }
  };

  // Open the search modal from any search trigger button.
  document.querySelectorAll('.search-button').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      openSearch();
    });
  });

  // Close the modal with the Escape/close button.
  modal.querySelector('[data-search-close]')?.addEventListener('click', closeSearch);

  // Handle clicks on recent-query items and the clear-history button.
  suggestionsBox?.addEventListener('click', (event) => {
    if (event.target.closest('[data-search-clear-recent]')) {
      clearRecent();
      return;
    }

    const option = event.target.closest('[data-query]');
    if (!option) return;

    input.value = option.dataset.query;
    hideSuggestions();
    runSearch();
  });

  // Switch search tabs when a type tab inside results is clicked.
  results.addEventListener('click', (event) => {
    const tab = event.target.closest('.search-type-tab');
    if (!tab) return;

    currentType = tab.dataset.type || 'all';
    runSearch();
  });

  // Log before navigating away via a result link, or close on backdrop click.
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

  // Open with Ctrl/Cmd+K and close with Escape.
  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      openSearch();
    }

    if (event.key === 'Escape') {
      closeSearch();
    }
  });

  // Debounce input changes and reset UI when the query is too short or empty.
  input.addEventListener('input', () => {
    window.clearTimeout(timer);
    window.clearTimeout(logTimer);

    const query = input.value.trim();

    if (query.length === 0) {
      controller?.abort();
      showDefaultState();
      loadSuggestions();
      return;
    }

    if (query.length < MIN_QUERY_LENGTH) {
      controller?.abort();
      showDefaultState();
      return;
    }

    timer = window.setTimeout(() => runSearch(), DEBOUNCE_MS);
  });

  // Reload recent suggestions when focusing an empty input.
  input.addEventListener('focus', () => {
    if (!input.value.trim()) {
      loadSuggestions();
    }
  });

  // Submit the search immediately without reloading the page.
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    window.clearTimeout(timer);
    runSearch();
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initSearch);
} else {
  initSearch();
}
