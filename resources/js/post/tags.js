let input;
let tagContainer;
let hiddenInput;
let tags = [];
let initialized = false;

/**
 * Re-render the tag chips and sync the hidden input value.
 */
function updateTags() {
  if (!initialized) {
    return;
  }

  tagContainer.innerHTML = '';
  tagContainer.classList.remove('hidden');

  tags.forEach((tag, index) => {
    if (!tag) {
      return;
    }

    const span = document.createElement('span');
    span.className =
      'inline-flex items-center gap-1.5 rounded-full border border-border bg-secondary px-2.5 py-1 font-mono text-[11px] text-foreground';

    span.innerHTML = `
        <span>#${tag}</span>
        <button type="button" class="text-muted-foreground transition-colors hover:text-destructive" onclick="removeTag(${index})" aria-label="Remove ${tag}">&times;</button>
      `;
    tagContainer.appendChild(span);
  });

  hiddenInput.value = tags.join(',');
}

/**
 * Tell the autosave pipeline that the tag list changed.
 */
function notifyTagsChanged() {
  window.dispatchEvent(new CustomEvent('editor:tags-changed'));
}

/**
 * Remove a tag chip by index.
 */
function removeTag(index) {
  tags.splice(index, 1);
  updateTags();
  notifyTagsChanged();
}

/**
 * Add a single tag while keeping the list unique.
 */
function addTag(tag) {
  if (tag && !tags.includes(tag)) {
    tags.push(tag);
  }
}

/**
 * Replace the tag list, used when restoring a saved draft.
 */
export function setEditorTags(nextTags) {
  initEditorTags();

  tags = Array.isArray(nextTags) ? nextTags.slice() : [];
  window.initialTags = tags.slice();

  if (!initialized) {
    return;
  }

  updateTags();
}

/**
 * Add every option currently selected in the available hashtags list.
 */
function addSelectedHashtags() {
  const select = document.getElementById('selectedHashtag');

  if (!select) {
    return;
  }

  [...select.selectedOptions].forEach((option) => addTag(option.value.trim()));

  updateTags();
  notifyTagsChanged();
  select.selectedIndex = -1; // Clear the selection after adding.
}

function onKeydown(event) {
  if (event.key !== 'Enter') {
    return;
  }

  event.preventDefault();
  const tag = input.value.trim();
  const regexTag = /^[A-Za-z0-9_-]+$/;

  if (tag && regexTag.test(tag) && !tags.includes(tag)) {
    input.placeholder = 'Type a hashtag and press Enter';
    addTag(tag);
    updateTags();
    notifyTagsChanged();
    input.value = '';
  } else if (!regexTag.test(tag)) {
    setTimeout(() => {
      input.value = '';
      input.placeholder = 'please type a valid hashtag';
    }, 50);
  }
}

function onPageShow(event) {
  if (!event.persisted) {
    return;
  }

  if (Array.isArray(window.initialTags)) {
    tags = window.initialTags.slice();
  }

  updateTags();
}

/**
 * Wire the tag widget. Safe to call when the widget is not on the page.
 */
export function initEditorTags() {
  if (initialized) {
    return;
  }

  input = document.getElementById('hashtagInput');
  tagContainer = document.getElementById('tagContainer');
  hiddenInput = document.getElementById('hashtagsHidden');

  if (!input || !tagContainer || !hiddenInput) {
    return;
  }

  initialized = true;
  tags = Array.isArray(window.initialTags) ? window.initialTags.slice() : [];

  input.addEventListener('keydown', onKeydown);

  // Expose helpers used by inline handlers and the draft restore code.
  window.setEditorTags = setEditorTags;
  window.removeTag = removeTag;
  window.addSelectedHashtags = addSelectedHashtags;

  // Re-render when the browser restores the page from its back/forward cache.
  window.addEventListener('pageshow', onPageShow);

  updateTags();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initEditorTags);
} else {
  initEditorTags();
}
