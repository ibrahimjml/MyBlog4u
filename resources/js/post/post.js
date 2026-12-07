import { initTinyMCE } from '../editor/tinymce';
import { attachFormData } from './attach-form-data';
import { createPostSubmit } from './create-post';
import { restoreDraft } from './restore-data';
import { createDraftAutosave } from './save-data-storage';
import './tags';
import { updatePostSubmit } from './update-post';

/**
 * Wire autosave, draft restore and AJAX submission for a post form.
 */
async function setupPostForm() {
  const { editor } = await initTinyMCE();
  const form = editor.getElement().closest('form');

  if (!form) {
    return;
  }

  const autosave =
    form.dataset.autoSaveMode === 'true'
      ? createDraftAutosave({ form, editor })
      : null;

  if (autosave) {
    await restoreDraft({ form, editor });

    editor.on('input change undo redo SetContent', () => autosave.schedule());
    form.addEventListener('input', () => autosave.schedule());
    form.addEventListener('change', () => autosave.schedule());
    window.addEventListener('editor:tags-changed', () => autosave.schedule());
    window.addEventListener('main-image:trigger', () => autosave.schedule());
    window.addEventListener('beforeunload', () => autosave.flush());
  }

  const submit =
    form.dataset.postMode === 'update'
      ? updatePostSubmit(form)
      : createPostSubmit(form);

  attachFormData({ form, editor, autosave, submit });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => setupPostForm());
} else {
  setupPostForm();
}
