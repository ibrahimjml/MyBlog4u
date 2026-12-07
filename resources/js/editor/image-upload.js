import { notify } from '../components/display-error';
import { request } from '../components/fetch';
// Default constraints used when a form does not expose dataset overrides.
const DEFAULT_MAX_WIDTH = 1920;
const DEFAULT_MAX_HEIGHT = 1920;
const DEFAULT_MAX_MB = 5;
const ALLOWED_TYPES = new Set(['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
const VALIDATION_DELAY = 400;

/**
 * Read the editor image limits from the closest form dataset.
 */
export function readLimits(form) {
  return {
    maxWidth: Number(form?.dataset?.editorImageMaxWidth) || DEFAULT_MAX_WIDTH,
    maxHeight: Number(form?.dataset?.editorImageMaxHeight) || DEFAULT_MAX_HEIGHT,
    maxMb: Number(form?.dataset?.editorImageMaxMb) || DEFAULT_MAX_MB,
  };
}

/**
 * Whether a src points at an image uploaded through the editor flow.
 */
export const isManagedEditorImage = (src) =>
  typeof src === 'string' &&
  !src.startsWith('blob:') &&
  !src.startsWith('data:') &&
  /(?:^|\/)TinyMCE[.-][A-Za-z0-9]+\.(?:jpe?g|png|gif|webp)(?:[?#]|$)/i.test(src);

/**
 * Parse a numeric pixel value from values such as "8000" or "8000px".
 */
function parsePixels(value) {
  const match = /^(\d+)(?:px)?$/i.exec(String(value ?? '').trim());

  return match ? Number(match[1]) : null;
}

/**
 * Read an explicit width/height from an image element.
 */
function readDimension(element, name) {
  if (!element) {
    return null;
  }

  return parsePixels(element.style?.[name]) ?? parsePixels(element.getAttribute(name));
}

/**
 * Parse a dimension declared inside an inline style string.
 */
function readStyleDimension(style, name) {
  if (typeof style !== 'string') {
    return null;
  }

  const match = new RegExp(`(?:^|;)\\s*${name}\\s*:\\s*(\\d+)px`, 'i').exec(style);

  return match ? Number(match[1]) : null;
}

/**
 * Find the editor image element currently linked to a selected blob.
 */
function findImageElement(editor, blobInfo) {
  const uri = blobInfo.blobUri();

  return (
    editor.dom.select('img').find((img) => {
      const src = img.getAttribute('src') || img.src;

      return src === uri;
    }) ?? null
  );
}

/**
 * Load the natural dimensions of an image from a URL.
 */
function loadDimensions(src) {
  return new Promise((resolve) => {
    const image = new Image();

    image.onload = () => resolve({ width: image.naturalWidth, height: image.naturalHeight });
    image.onerror = () => resolve({ width: null, height: null });
    image.src = src;
  });
}

/**
 * Read the dimensions of a blob, preferring the faster createImageBitmap API.
 */
async function blobDimensions(blobInfo) {
  const blob = blobInfo.blob();

  if (typeof createImageBitmap === 'function') {
    try {
      const bitmap = await createImageBitmap(blob);
      const dimensions = { width: bitmap.width, height: bitmap.height };
      bitmap.close?.();

      return dimensions;
    } catch (error) {
      // Fall back to an Image element below.
    }
  }

  return loadDimensions(blobInfo.blobUri());
}

/**
 * Resolve the dimensions the user is trying to insert.
 */
async function resolveDimensions({ editor, blobInfo, element, src }) {
  const width = readDimension(element, 'width');
  const height = readDimension(element, 'height');

  if (width && height) {
    return { width, height };
  }

  const natural = blobInfo ? await blobDimensions(blobInfo) : await loadDimensions(src);

  return {
    width: width || natural.width,
    height: height || natural.height,
  };
}

/**
 * Validate width/height against the configured target limits.
 */
function dimensionLimitError(width, height, limits) {
  if (width && width > limits.maxWidth) {
    return `The image width may not be greater than ${limits.maxWidth} pixels.`;
  }

  if (height && height > limits.maxHeight) {
    return `The image height may not be greater than ${limits.maxHeight} pixels.`;
  }

  return null;
}

/**
 * Validate file type, size, readable dimensions and the target limits.
 */
function dimensionError({ width, height, size, type, limits }) {
  if (type && !ALLOWED_TYPES.has(type)) {
    return 'Only JPEG, PNG, GIF, and WebP images can be uploaded.';
  }

  if (typeof size === 'number' && size > limits.maxMb * 1024 * 1024) {
    return `The image may not be greater than ${limits.maxMb} MB.`;
  }

  if (!width || !height) {
    return 'Unable to read the image dimensions.';
  }

  return dimensionLimitError(width, height, limits);
}

/**
 * Validate and upload a blob selected inside the editor.
 */
export async function uploadEditorImage(editor, blobInfo) {
  if (!editor) {
    throw new Error('The editor is not ready.');
  }

  const form = editor.getElement().closest('form');
  const limits = readLimits(form);
  const blob = blobInfo.blob();
  const { width, height } = await resolveDimensions({
    editor,
    blobInfo,
    element: findImageElement(editor, blobInfo),
    src: blobInfo.blobUri(),
  });

  const error = dimensionError({ width, height, size: blob.size, type: blob.type, limits });

  if (error) {
    throw new Error(error);
  }

  const formData = new FormData();
  formData.append('tiny-image', blob, blobInfo.filename());
  formData.append('width', String(width));
  formData.append('height', String(height));

  let result;

  try {
    result = await request('/upload-image', { method: 'POST', body: formData });
  } catch (requestError) {
    const data = requestError.data;
    const message =
      data?.error ||
      data?.errors?.['tiny-image']?.[0] ||
      data?.errors?.width?.[0] ||
      data?.errors?.height?.[0] ||
      data?.message ||
      requestError.message;

    throw new Error(message);
  }

  if (!result || typeof result.location !== 'string') {
    throw new Error('Invalid response format from server.');
  }

  return result.location;
}

/**
 * Ask the server to delete a managed editor image.
 */
export function deleteEditorImage(src) {
  return request('/image-delete', { method: 'POST', body: { image: src } });
}

/**
 * Delete managed images from storage when removed with backspace or delete.
 */
export function attachImageDeletion(editor) {
  editor.on('keydown', (event) => {
    if (event.keyCode !== 8 && event.keyCode !== 46) {
      return;
    }

    const selectedNode = editor.selection.getNode();

    if (!selectedNode || selectedNode.nodeName !== 'IMG') {
      return;
    }

    const imageSrc = selectedNode.getAttribute('src');

    if (!isManagedEditorImage(imageSrc)) {
      return;
    }

    deleteEditorImage(imageSrc)
      .then(() => notify('success', 'Image deleted.'))
      .catch((error) => {
        if (error.status === 404) {
          notify('success', 'Image deleted.');

          return;
        }

        notify('error', error.message);
      });
  });
}

/**
 * Collect every unresolved (blob/data) image that violates the limits.
 */
async function findInvalidImages(editor) {
  const form = editor.getElement().closest('form');
  const limits = readLimits(form);
  const images = editor.dom.select('img').filter((img) => {
    const src = img.getAttribute('src') || '';

    return src.startsWith('blob:') || src.startsWith('data:image/');
  });

  const errors = [];

  for (const image of images) {
    const src = image.getAttribute('src') || '';
    const blobInfo = editor.editorUpload?.blobCache?.getByUri(src);
    const { width, height } = await resolveDimensions({ editor, blobInfo, element: image, src });
    const blob = blobInfo?.blob();
    const message = dimensionError({
      width,
      height,
      size: blob?.size,
      type: blob?.type,
      limits,
    });

    if (message) {
      errors.push({ element: image, src, message });
    }
  }

  return errors;
}

/**
 * Continuously validate unresolved images and highlight invalid ones.
 */
export function attachImageValidation(editor) {
  let timer = null;
  const notified = new Set();

  editor.on('init', () => {
    editor.dom.addStyle(
      'img[data-mce-image-error]{outline:2px solid #dc2626;outline-offset:2px}'
    );
  });

  const run = async () => {
    const invalid = await findInvalidImages(editor);
    const invalidSources = new Set(invalid.map((item) => item.src));

    editor.dom.select('img').forEach((image) => {
      const src = image.getAttribute('src');

      if (!src) {
        return;
      }

      if (invalidSources.has(src)) {
        editor.dom.setAttrib(image, 'data-mce-image-error', '1');
      } else if (image.hasAttribute('data-mce-image-error')) {
        editor.dom.removeAttrib(image, 'data-mce-image-error');
      }
    });

    invalid.forEach((item) => {
      if (!notified.has(item.src)) {
        notify('error', item.message);
        notified.add(item.src);
      }
    });

    notified.forEach((src) => {
      if (!invalidSources.has(src)) {
        notified.delete(src);
      }
    });
  };

  editor.on('change SetContent', () => {
    clearTimeout(timer);
    timer = setTimeout(run, VALIDATION_DELAY);
  });
}

/**
 * Remove validation highlight markers before submitting.
 */
export function clearImageErrorMarkers(editor) {
  editor.dom.select('img[data-mce-image-error]').forEach((image) => {
    editor.dom.removeAttrib(image, 'data-mce-image-error');
  });
}

/**
 * Validate unresolved images right before the form is submitted.
 */
export async function validateBeforeSubmit(editor) {
  const invalid = await findInvalidImages(editor);

  return invalid.length ? invalid[0].message : null;
}

/**
 * Whether the editor content still contains blob/data image sources.
 */
export function hasUnresolvedImages(editor) {
  return /<img\b[^>]*\bsrc=["'](?:blob:|data:image\/)/i.test(editor.getContent());
}

/**
 * Prevent the image dialog from inserting/updating images outside the limits.
 *
 * TinyMCE only validates uploads once the dialog is submitted, which would
 * leave an invalid image in the editor. Blocking the command keeps the
 * invalid image out of the content and avoids a pointless backend request.
 */
export function attachImageDimensionGuard(editor) {
  editor.on('BeforeExecCommand', (event) => {
    if (event.command !== 'mceUpdateImage' || !event.value) {
      return;
    }

    const form = editor.getElement().closest('form');
    const limits = readLimits(form);
    const width = parsePixels(event.value.width) ?? readStyleDimension(event.value.style, 'width');
    const height = parsePixels(event.value.height) ?? readStyleDimension(event.value.style, 'height');
    const message = dimensionLimitError(width, height, limits);

    if (message) {
      event.preventDefault();
      notify('error', message);
    }
  });
}

/**
 * Upload pending editor images before a native (non-AJAX) form submission.
 *
 * Forms handled by the post pipeline set `data-post-mode` and use their own
 * AJAX submit handler instead.
 */
export function attachNativeFormSubmission(editor, form) {
  if (!form || form.dataset.nativeSubmitAttached === 'true') {
    return;
  }

  form.dataset.nativeSubmitAttached = 'true';

  const nativeSubmit = HTMLFormElement.prototype.submit.bind(form);
  let submitting = false;

  const submitNow = async () => {
    if (submitting) {
      return;
    }

    submitting = true;

    const validationError = await validateBeforeSubmit(editor);

    if (validationError) {
      notify('error', validationError);
      submitting = false;

      return;
    }

    try {
      const results = await editor.uploadImages();
      const failures = (results || []).filter((result) => !result.status);

      if (failures.length) {
        notify('error', 'One or more images could not be uploaded. Please replace them and try again.');
        submitting = false;

        return;
      }

      if (hasUnresolvedImages(editor)) {
        notify('error', 'Some images could not be uploaded. Please remove or retry them before saving.');
        submitting = false;

        return;
      }

      clearImageErrorMarkers(editor);
      editor.save();
      nativeSubmit();
    } catch (error) {
      notify('error', error.message || 'Unable to submit the form.');
      submitting = false;
    }
  };

  form.submit = submitNow;

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    submitNow();
  });
}

/**
 * Attach every image behaviour used by the rich text editor.
 */
export function attachEditorImageBehaviors(editor) {
  attachImageDeletion(editor);
  attachImageValidation(editor);
  attachImageDimensionGuard(editor);
}