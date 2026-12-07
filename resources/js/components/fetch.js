/**
 * Read the CSRF token from the document meta tag.
 */
export const csrfToken = () =>
  document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

/**
 * Send a request and normalize the JSON response and error handling.
 */
export async function request(url, { method = 'GET', body = null, headers = {}, ...options } = {}) {
  const isFormData = body instanceof FormData;
  const finalHeaders = {
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    ...headers,
  };
  const token = csrfToken();

  if (method !== 'GET' && token) {
    finalHeaders['X-CSRF-TOKEN'] = token;
  }

  if (method !== 'GET' && body !== null && !isFormData && !finalHeaders['Content-Type']) {
    finalHeaders['Content-Type'] = 'application/json';
  }

  const response = await fetch(url, {
    method,
    body:
      body === null || typeof body === 'string' || isFormData
        ? body
        : JSON.stringify(body),
    headers: finalHeaders,
    credentials: 'same-origin',
    ...options,
  });

  const text = await response.text();
  let data = null;

  if (text) {
    try {
      data = JSON.parse(text);
    } catch (error) {
      data = { message: text };
    }
  }

  if (!response.ok) {
    const requestError = new Error(
      data?.message || `Request failed with status ${response.status}.`
    );
    requestError.status = response.status;
    requestError.data = data;

    throw requestError;
  }

  return data;
}

/**
 * Submit multipart form data.
 */
export const postForm = (url, formData) => request(url, { method: 'POST', body: formData });

/**
 * Submit a JSON payload.
 */
export const postJson = (url, payload) => request(url, { method: 'POST', body: payload });
