import { request } from '../components/fetch';
import { saveGuestRecent } from './get-recent';

/**
 * Persist a completed search (localStorage for guests, server for logged-in users).
 *
 * @param {{isAuthenticated: boolean, logUrl: ?string, search: {query: string, type: string, counts: object}}} options
 * @returns {Promise<void>}
 */
export const createSearchLog = ({ isAuthenticated, logUrl, search }) => {
  if (!isAuthenticated) {
    saveGuestRecent(search.query, search.type);
    return Promise.resolve();
  }

  if (!logUrl) return Promise.resolve();

  return request(logUrl, {
    method: 'POST',
    keepalive: true,
    body: {
      search: search.query,
      type: search.type,
      counts: search.counts,
    },
  }).then(() => undefined);
};
