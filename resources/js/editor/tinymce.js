import '../prism';
import tinymce from 'tinymce';
import prismCustomUrl from '../../css/custom/prism.css?url';
import 'tinymce/skins/ui/oxide/skin.min.css';
import 'tinymce/skins/content/default/content.min.css';
import 'tinymce/icons/default/icons';
import 'tinymce/themes/silver/theme';
import 'tinymce/models/dom/model';
import 'tinymce/plugins/emoticons';
import 'tinymce/plugins/emoticons/js/emojis';
import 'tinymce/plugins/image';
import 'tinymce/plugins/code';
import 'tinymce/plugins/codesample';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/media';
import {
  attachEditorImageBehaviors,
  attachNativeFormSubmission,
  uploadEditorImage,
} from './image-upload';

let editorInstance = null;
let initPromise = null;

/**
 * Initialize TinyMCE once and resolve with the editor instance.
 */
export function initTinyMCE() {
  if (initPromise) {
    return initPromise;
  }

  initPromise = new Promise((resolve) => {
    tinymce.init({
      selector: '#textarea',
      plugins: 'code codesample image link lists media emoticons',
      codesample_global_prismjs: true,
      codesample_dialog_width: 600,
      codesample_dialog_height: 425,
      toolbar:
        'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media emoticons | code codesample',
      mobile: {
        toolbar_mode: 'wrap',
      },
      license_key: 'gpl',
      sandbox_iframes: false,
      automatic_uploads: false,
      images_upload_credentials: true,
      images_upload_handler: (blobInfo) => uploadEditorImage(editorInstance, blobInfo),

      setup(editor) {
        editorInstance = editor;

        attachEditorImageBehaviors(editor);

        editor.on('init', () => {
          const form = editor.getElement().closest('form');

          if (form && !form.dataset.postMode) {
            attachNativeFormSubmission(editor, form);
          }

          resolve({
            editor,
            form,
          });
        });

        editor.on('ExecCommand', (event) => {
          if (event.command === 'mceCodeSample') {
            editor.focus();
          }
        });
      },

      content_css: [prismCustomUrl],
      document_base_url: '/',
      relative_urls: false,
      remove_script_host: false,
      skin: false,
    });
  });

  return initPromise;
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => initTinyMCE());
} else {
  initTinyMCE();
}
