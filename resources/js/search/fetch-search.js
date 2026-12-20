import { request } from '../components/fetch';

/**
 * Request search results for a query and tab type.
 *
 * @param {{url: string, query: string, type: string, signal: AbortSignal}} options
 * @returns {Promise<{html: string, counts?: object}>}
 */
export const fetchSearch = ({ url, query, type, signal }) => {
  const target = new URL(url, window.location.origin);

  target.searchParams.set('search', query);
  target.searchParams.set('type', type);

  return request(target.toString(), { signal });
};
