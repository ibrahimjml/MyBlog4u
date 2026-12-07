import { postForm } from '../components/fetch';

/**
 * Send a new post to the create endpoint.
 */
export function createPostSubmit(form) {
  return (formData) => postForm(form.action, formData);
}
