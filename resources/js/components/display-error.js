const FIELD_ERROR_CLASS =
  'mt-1.5 font-mono text-[11px] text-destructive';

/**
 * Show a toastr message when the library is available on the page.
 */
export const notify = (type, message) => {
  if (window.toastr && typeof window.toastr[type] === 'function') {
    window.toastr[type](message, '', { timeOut: 3200 });
  }
};

function escapeSelector(value) {
  return window.CSS?.escape ? CSS.escape(value) : String(value).replace(/["\\]/g, '\\$&');
}

/**
 * Find the form field an error belongs to.
 */
function fieldFor(form, name) {
  if (name === 'hashtag') {
    return form.querySelector('#hashtagInput') ?? form.querySelector('[name="hashtag"]');
  }

  const direct = form.querySelector(`[name="${escapeSelector(name)}"]`);

  if (direct) {
    return direct;
  }

  const base = name.split('.')[0];
  const candidates = [base, `${base}[]`];

  for (const candidate of candidates) {
    const field = form.querySelector(`[name="${escapeSelector(candidate)}"]`);

    if (field) {
      return field;
    }
  }

  return null;
}

/**
 * Remove every error rendered by this module.
 */
export function clearErrors(form) {
  if (!form) {
    return;
  }

  form.querySelectorAll('[data-error-for]').forEach((element) => element.remove());

  form.querySelectorAll('[aria-invalid="true"]').forEach((field) => {
    field.removeAttribute('aria-invalid');
    field.classList.remove('border-destructive');
  });
}

/**
 * Render Laravel validation errors next to their fields.
 */
export function showErrors(form, errors) {
  if (!form) {
    return;
  }

  clearErrors(form);

  if (!errors || typeof errors !== 'object') {
    return;
  }

  const messages = [];

  Object.entries(errors).forEach(([name, value]) => {
    const message = Array.isArray(value) ? value[0] : value;

    if (!message) {
      return;
    }

    messages.push(message);

    const field = fieldFor(form, name);

    if (!field) {
      return;
    }

    field.classList.add('border-destructive');
    field.setAttribute('aria-invalid', 'true');

    const error = document.createElement('p');
    error.className = FIELD_ERROR_CLASS;
    error.dataset.errorFor = name;
    error.textContent = message;

    field.insertAdjacentElement('afterend', error);
  });

  if (messages.length) {
    notify('error', messages[0]);
  }
}
