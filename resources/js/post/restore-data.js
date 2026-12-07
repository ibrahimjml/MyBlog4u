import { notify } from '../components/display-error';
import { formatSize } from './image-render';
import {
  hasDraftContent,
  readDraft,
  removeDraft,
  setMainImageData,
} from './save-data-storage';
import { setEditorTags } from './tags';

/**
 * Apply a saved draft value to a text field, overriding the server value.
 */
function applyField(form, name, value) {
  const input = form.querySelector(`[name="${name}"]`);

  if (input && typeof value === 'string') {
    input.value = value;
  }
}

/**
 * Restore hashtags into the tag widget.
 */
function restoreTags(form, tagList) {
  const tags =
    typeof tagList === 'string'
      ? tagList
          .split(',')
          .map((tag) => tag.trim())
          .filter(Boolean)
      : null;

  if (tags === null) {
    return;
  }

  setEditorTags(tags);

  const hiddenTags = form.querySelector('[name="hashtag"]');

  if (hiddenTags) {
    hiddenTags.value = tags.join(',');
  }
}

/**
 * Restore the selected categories on the multi-select input.
 */
function restoreCategories(form, values) {
  if (!Array.isArray(values)) {
    return;
  }

  const select = form.querySelector('[name="categories[]"]');

  if (!select) {
    return;
  }

  const selected = new Set(values.map(String));

  [...select.options].forEach((option) => {
    option.selected = selected.has(option.value);
  });
}

/**
 * Restore the "allow comments" toggle state.
 */
function restoreToggle(form, enabled) {
  const toggle = form.querySelector('[name="enabled"]');

  if (toggle && typeof enabled === 'boolean') {
    toggle.checked = enabled;
  }
}

/**
 * Restore the cover image preview and file input from a draft data URL.
 */
async function restoreMainImage(form, dataUrl) {
  if (typeof dataUrl !== 'string' || !dataUrl.startsWith('data:image/')) {
    return;
  }

  const input = form.querySelector('[name="image"]');
  const preview = form.querySelector('#imagePreview');
  const container = form.querySelector('#imageContainer');
  const sizeLabel = form.querySelector('#fileSize');
  const maxMb = Number(form.dataset.editorImageMaxMb) || 5;

  if (!input || !preview) {
    return;
  }

  let blob;

  try {
    blob = await (await fetch(dataUrl)).blob();
  } catch (error) {
    return;
  }

  const extension = (blob.type.split('/')[1] || 'png').replace('jpeg', 'jpg');
  const file = new File([blob], `draft-cover.${extension}`, { type: blob.type });
  let assigned = false;

  if (typeof DataTransfer === 'function') {
    try {
      const transfer = new DataTransfer();
      transfer.items.add(file);
      input.files = transfer.files;
      assigned = true;
    } catch (error) {
      assigned = false;
    }
  }

  preview.src = dataUrl;
  container?.classList.remove('hidden');

  if (sizeLabel) {
    sizeLabel.textContent = formatSize(blob.size, maxMb);
  }

  setMainImageData(form, dataUrl);

  if (assigned) {
    input.dispatchEvent(new Event('change', { bubbles: true }));
  } else {
    notify('warning', 'Cover image preview restored. Please re-select the image before saving.');
  }
}

/**
 * Restore a saved draft into the form and editor, if one exists.
 */
export async function restoreDraft({ form, editor }) {
  const draft = readDraft(form);

  if (!draft) {
    return;
  }

  if (!hasDraftContent(draft)) {
    removeDraft(form);

    return;
  }

  applyField(form, 'title', draft.title);
  applyField(form, 'short_excerpt', draft.shortExcerpt);

  if (editor && typeof draft.bodyMarkdown === 'string') {
    editor.setContent(draft.bodyMarkdown);
  }

  restoreTags(form, draft.tagList);
  restoreCategories(form, draft.categories);
  restoreToggle(form, draft.enabled);

  await restoreMainImage(form, draft.mainImage);

  notify('info', 'Draft restored.');
}
