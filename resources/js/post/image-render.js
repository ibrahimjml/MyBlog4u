
import { setMainImageData } from './save-data-storage';



/**
 * Format a file size in megabytes for the cover preview label.
 */
export function formatSize(bytes, maxMb) {
  const size = (bytes / (1024 * 1024)).toFixed(2);

  return maxMb ? `${size} MB / ${maxMb} MB` : `${size} MB`;
}

/**
 * Wire the cover image input to its preview, size label and draft cache.
 */
export function attachMainImagePreview(form) {
  const input = form.querySelector('[name="image"]');
  const preview = form.querySelector('#imagePreview');
  const container = form.querySelector('#imageContainer');
  const cancel = form.querySelector('#cancelPreview');
  const sizeLabel = form.querySelector('#fileSize');
  const removeInput = form.querySelector('[name="remove_image"]');
  const maxMb = Number(form.dataset.editorImageMaxMb) || 5;

  if (!input || !preview) {
    return null;
  }

  const clear = () => {
    input.value = '';
    preview.src = '#';
    container?.classList.add('hidden');

    if (sizeLabel) {
      sizeLabel.textContent = '';
    }

    if (removeInput) {
      removeInput.value = '1';
    }

    setMainImageData(form, null);
  };

  // Notify the autosave pipeline that the cover image was removed.
  const notifyMainImageDeleted = () => {
    window.dispatchEvent(new CustomEvent('main-image:trigger'));
  };

  input.addEventListener('change', (event) => {
    const file = event.target.files?.[0];

    if (removeInput) {
      removeInput.value = '0';
    }

    if (!file) {
      preview.src = '#';
      container?.classList.add('hidden');
      setMainImageData(form, null);

      return;
    }

    const reader = new FileReader();

    reader.onload = (readerEvent) => {
      const dataUrl = readerEvent.target.result;

      preview.src = dataUrl;
      container?.classList.remove('hidden');

      if (sizeLabel) {
        sizeLabel.textContent = formatSize(file.size, maxMb);
      }

      setMainImageData(form, typeof dataUrl === 'string' ? dataUrl : null);
    };

    reader.readAsDataURL(file);
  });

  cancel?.addEventListener('click', () => {
    clear();
    notifyMainImageDeleted();
  });

  return { clear };
}
