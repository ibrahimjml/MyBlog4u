import { request } from '../components/fetch';

const GUEST_STORAGE_KEY = 'search.recent';
const RECENT_LIMIT = 10;

/**
 * Read guest recent searches from localStorage, failing safely.
 *
 * @returns {Array<{query: string, scope: string}>}
 */
export const readGuestRecent = () => {
  try {
    const parsed = JSON.parse(window.localStorage.getItem(GUEST_STORAGE_KEY) || '[]');

    return Array.isArray(parsed)
      ? parsed.filter((entry) => entry && typeof entry.query === 'string')
      : [];
  } catch (error) {
    return [];
  }
};

/**
 * Persist guest recent searches to localStorage.
 *
 * @param {Array<{query: string, scope: string}>} entries
 */
export const writeGuestRecent = (entries) => {
  try {
    window.localStorage.setItem(GUEST_STORAGE_KEY, JSON.stringify(entries));
  } catch (error) {
    /* ignore */
  }
};

/**
 * Save a guest search to localStorage, newest first and capped.
 *
 * @param {string} query
 * @param {string} scope
 */
export const saveGuestRecent = (query, scope) => {
  const entries = readGuestRecent().filter(
    (entry) => !(entry.query === query && (entry.scope || 'all') === scope),
  );

  entries.unshift({ query, scope });
  writeGuestRecent(entries.slice(0, RECENT_LIMIT));
};

/**
 * Filter guest entries by scope and return unique queries, newest first.
 *
 * @param {Array<{query: string, scope: string}>} entries
 * @param {string|null} scope
 * @returns {string[]}
 */
export const filterGuestRecent = (entries, scope) => {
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

/**
 * Clear guest recent searches for all scopes or one scope.
 *
 * @param {string|null} scope
 */
export const clearGuestRecent = (scope) => {
  if (!scope) {
    writeGuestRecent([]);
    return;
  }

  writeGuestRecent(
    readGuestRecent().filter((entry) => (entry.scope || 'all') !== scope),
  );
};

/**
 * Load recent searches from localStorage (guest) or the server (logged in).
 *
 * @param {{isAuthenticated: boolean, suggestionsUrl: ?string, scope: ?string, signal?: AbortSignal}} options
 * @returns {Promise<string[]>}
 */
export const getRecent = async ({ isAuthenticated, suggestionsUrl, scope, signal }) => {
  if (!isAuthenticated) {
    return filterGuestRecent(readGuestRecent(), scope);
  }

  if (!suggestionsUrl) return [];

  const url = new URL(suggestionsUrl, window.location.origin);

  if (scope) {
    url.searchParams.set('model', scope);
  }

  const data = await request(url.toString(), { signal });

  return Array.isArray(data?.recent) ? data.recent : [];
};

/**
 * Clear recent searches from localStorage (guest) or the server (logged in).
 *
 * @param {{isAuthenticated: boolean, clearUrl: ?string, scope: ?string}} options
 */
export const clearRecent = async ({ isAuthenticated, clearUrl, scope }) => {
  if (!isAuthenticated) {
    clearGuestRecent(scope);
    return;
  }

  if (!clearUrl) return;

  await request(clearUrl, {
    method: 'DELETE',
    body: scope ? { model: scope } : {},
  });
};
