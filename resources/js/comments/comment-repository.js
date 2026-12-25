import { request } from '../components/fetch';

const routes = () => window.COMMENT_ROUTES ?? {};

const route = (name, params = {}) => {
  let url = routes()[name] ?? '';

  Object.entries(params).forEach(([key, value]) => {
    url = url.replaceAll(
      `__${key.toUpperCase()}__`,
      encodeURIComponent(value ?? '')
    );
  });

  return url;
};

export const searchUsers = (query, { signal } = {}) => {
  const url = new URL(route('searchUsers'), window.location.origin);

  url.searchParams.set('q', query);

  return request(url.toString(), { signal });
};

export const addComment = (postId, payload) =>
  request(route('create', { post: postId }), {
    method: 'POST',
    body: payload,
  });

export const addReply = (commentId, payload) =>
  request(route('reply', { comment: commentId }), {
    method: 'POST',
    body: payload,
  });

export const editComment = (commentId, payload) =>
  request(route('edit', { comment: commentId }), {
    method: 'PUT',
    body: payload,
  });

export const deleteComment = (commentId) =>
  request(route('destroy', { comment: commentId }), {
    method: 'DELETE',
    body: { id: commentId },
  });
