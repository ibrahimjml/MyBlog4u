import { postForm } from '../components/fetch';

/**
 * Send an existing post to the update endpoint.
 */
export function updatePostSubmit(form) {
  return (formData) => postForm(form.action, formData);
}
