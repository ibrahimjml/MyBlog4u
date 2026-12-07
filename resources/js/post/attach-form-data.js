import { clearErrors, notify, showErrors } from '../components/display-error';
import { attachMainImagePreview } from './image-render';
import {
  clearImageErrorMarkers,
  hasUnresolvedImages,
  validateBeforeSubmit,
} from '../editor/image-upload';

/**
 * Toggle the submit buttons while a request is running.
 */
function createLoadingState(form) {
  const buttons = Array.from(
    document.querySelectorAll(
      `button[type="submit"][form="${form.id}"], form#${form.id} button[type="submit"]`
    )
  );

  return (busy) => {
    form.dataset.postSubmitting = busy ? 'true' : 'false';

    buttons.forEach((button) => {
      button.disabled = busy;
      button.classList.toggle('opacity-70', busy);

      if (busy) {
        button.dataset.originalText = button.textContent;
        button.textContent = 'Saving...';

        return;
      }

      if (button.dataset.originalText) {
        button.textContent = button.dataset.originalText;
        delete button.dataset.originalText;
      }
    });
  };
}

/**
 * Attach the cover image preview and AJAX submission pipeline.
 *
 * `submit` receives the prepared FormData and must return the normalized
 * response payload.
 */
export function attachFormData({ form, editor, autosave, submit }) {
  if (!form) {
    return null;
  }

  attachMainImagePreview(form);

  if (form.dataset.postSubmitAttached === 'true') {
    return null;
  }

  form.dataset.postSubmitAttached = 'true';

  let submitting = false;
  const setLoading = createLoadingState(form);

  const reset = () => {
    submitting = false;
    setLoading(false);
  };

  // Validate, upload pending images and send the form without a page reload.
  const submitNow = async () => {
    if (submitting) {
      return;
    }

    submitting = true;
    setLoading(true);
    clearErrors(form);

    const validationError = await validateBeforeSubmit(editor);

    if (validationError) {
      notify('error', validationError);
      reset();

      return;
    }

    try {
      const results = await editor.uploadImages();
      const failures = (results || []).filter((result) => !result.status);

      if (failures.length) {
        notify('error', 'One or more images could not be uploaded. Please replace them and try again.');
        reset();

        return;
      }

      if (hasUnresolvedImages(editor)) {
        notify('error', 'Some images could not be uploaded. Please remove or retry them before saving.');
        reset();

        return;
      }

      clearImageErrorMarkers(editor);
      editor.save();

      const response = await submit(new FormData(form));

      autosave?.clear();

      if (response?.redirect) {
        window.location.assign(response.redirect);

        return;
      }

      if (response?.message) {
        notify('success', response.message);
      }

      reset();
    } catch (error) {
      if (error.status === 422) {
        showErrors(form, error.data?.errors);
      } else if (error.status === 419) {
        notify('error', 'Your session expired. Please refresh the page and try again.');
      } else {
        notify('error', error.message || 'Unable to save the post.');
      }

      reset();
    }
  };

  form.submit = submitNow;

  form.addEventListener('submit', (event) => {
    event.preventDefault();

    if (submitting) {
      return;
    }

    submitNow();
  });

  return { submitNow };
}
