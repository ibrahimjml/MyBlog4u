const DRAFT_PREFIX = 'post-editor-v1-';
const SAVE_DELAY = 800;

const mainImageCache = new WeakMap();

/**
 * Resolve the localStorage key used for a form's draft.
 */
export function draftKey(form) {
  if (form?.dataset?.draftKey) {
    return form.dataset.draftKey;
  }

  return `${DRAFT_PREFIX}${window.location.origin}${window.location.pathname}`;
}

/**
 * Read and parse the saved draft for a form.
 */
export function readDraft(form) {
  try {
    const raw = window.localStorage.getItem(draftKey(form));

    return raw ? JSON.parse(raw) : null;
  } catch (error) {
    return null;
  }
}

/**
 * Persist a draft payload for a form.
 */
export function saveDraft(form, payload) {
  try {
    window.localStorage.setItem(draftKey(form), JSON.stringify(payload));

    return true;
  } catch (error) {
    return false;
  }
}

/**
 * Remove a form's draft from localStorage.
 */
export function removeDraft(form) {
  try {
    window.localStorage.removeItem(draftKey(form));
  } catch (error) {
    // Storage may be unavailable (private mode); nothing to clear.
  }
}

/**
 * Cache the cover image data URL for the next draft save.
 */
export function setMainImageData(form, dataUrl) {
  if (dataUrl) {
    mainImageCache.set(form, dataUrl);
  } else {
    mainImageCache.delete(form);
  }
}

/**
 * Read the cached cover image data URL for a form.
 */
export function getMainImageData(form) {
  return mainImageCache.get(form) ?? null;
}

/**
 * Serialize editor content without transient validation attributes.
 */
export function serializeContent(editor) {
  return editor ? editor.getContent().replace(/\sdata-mce-image-error="[^"]*"/gi, '') : '';
}

/**
 * Remove embedded blob/data images so a draft can still be stored.
 */
function stripEmbeddedImages(html) {
  return (html ?? '').replace(/<img\b[^>]*\bsrc=["'](?:data:image\/|blob:)[^"']*["'][^>]*>/gi, '');
}

/**
 * Extract plain text from an HTML string.
 */
function stripHtml(html) {
  if (!html) {
    return '';
  }

  const template = document.createElement('template');
  template.innerHTML = html;

  return (template.content.textContent ?? '').trim();
}

/**
 * Read the currently selected category ids from the form.
 */
function selectedCategories(form) {
  return [...form.querySelectorAll('[name="categories[]"] option:checked')].map(
    (option) => option.value
  );
}

/**
 * Build the draft payload from the current form and editor state.
 */
export function draftPayload(form, editor) {
  return {
    title: form.querySelector('[name="title"]')?.value ?? '',
    shortExcerpt: form.querySelector('[name="short_excerpt"]')?.value ?? '',
    tagList: form.querySelector('[name="hashtag"]')?.value ?? '',
    categories: selectedCategories(form),
    mainImage: getMainImageData(form),
    bodyMarkdown: serializeContent(editor),
    enabled: Boolean(form.querySelector('[name="enabled"]')?.checked),
    updatedAt: new Date().toISOString(),
  };
}

/**
 * Whether a payload contains anything worth restoring.
 */
export function hasDraftContent(payload) {
  if (!payload) {
    return false;
  }

  const text = (value) => (typeof value === 'string' ? value.trim() : '');

  return Boolean(
    text(payload.title) ||
      text(payload.shortExcerpt) ||
      text(payload.tagList) ||
      (Array.isArray(payload.categories) && payload.categories.length) ||
      (typeof payload.mainImage === 'string' && payload.mainImage) ||
      stripHtml(payload.bodyMarkdown) ||
      /<img\b/i.test(payload.bodyMarkdown ?? '') ||
      payload.enabled
  );
}

/**
 * Create a debounced autosave controller bound to a form and editor.
 */
export function createDraftAutosave({ form, editor }) {
  let timer = null;
  let cleared = false;
  let dirty = false;
  let restoring = false;

  // Persist the current payload, dropping optional parts if storage is full.
  const save = () => {
    const payload = draftPayload(form, editor);

    if (!hasDraftContent(payload)) {
      removeDraft(form);

      return false;
    }

    if (saveDraft(form, payload)) {
      return true;
    }

    const withoutCover = { ...payload, mainImage: null };

    if (payload.mainImage && saveDraft(form, withoutCover)) {
      return true;
    }

    const withoutImages = {
      ...withoutCover,
      bodyMarkdown: stripEmbeddedImages(payload.bodyMarkdown),
    };

    if (withoutImages.bodyMarkdown !== payload.bodyMarkdown) {
      return saveDraft(form, withoutImages);
    }

    return false;
  };

  // Immediately write a pending draft (used before the page unloads).
  const flush = () => {
    clearTimeout(timer);
    timer = null;

    if (cleared || restoring || !dirty) {
      return;
    }

    dirty = false;
    save();
  };

  // Debounce draft writes while the user keeps typing.
  const schedule = () => {
    if (cleared || restoring) {
      return;
    }

    dirty = true;
    clearTimeout(timer);
    timer = setTimeout(flush, SAVE_DELAY);
  };

  // Stop autosaving and drop the stored draft after a successful submit.
  const clear = () => {
    cleared = true;
    dirty = false;
    clearTimeout(timer);
    timer = null;
    setMainImageData(form, null);
    removeDraft(form);
  };

  // Suppress autosave while a stored draft is being restored.
  const beginRestore = () => {
    restoring = true;
  };

  // Resume autosave once restoration is finished.
  const endRestore = () => {
    restoring = false;
    dirty = false;
  };

  return { schedule, flush, clear, beginRestore, endRestore };
}
