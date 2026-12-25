import { searchUsers } from './comment-repository';

let mentionController = null;

const getDropdown = () => document.getElementById('mention-dropdown');

const escapeHtml = (value) =>
  String(value ?? '').replace(
    /[&<>"']/g,
    (character) =>
      ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
      })[character]
  );

const hideMentionDropdown = () => {
  const dropdown = getDropdown();

  if (!dropdown) return;

  dropdown.classList.add('hidden');
  dropdown.innerHTML = '';
  dropdown.currentTextarea = null;
};

const showMentionDropdown = (users, textarea) => {
  const dropdown = getDropdown();

  if (!dropdown) return;

  if (!Array.isArray(users) || !users.length) {
    hideMentionDropdown();
    return;
  }

  dropdown.innerHTML = users
    .map(
      (user) => `
  <div class="flex cursor-pointer items-center gap-3 px-3 py-2 hover:bg-secondary mention-item"
       data-id="${escapeHtml(user.id)}"
       data-username="${escapeHtml(user.username)}">

    <img
      data-slot="hover-card-trigger"
      data-avatar="${escapeHtml(JSON.stringify(user))}"
      src="${escapeHtml(user.avatar_url)}"
      alt="${escapeHtml(user.username)}"
      class="h-8 w-8 rounded-full object-cover"
    />

    <div class="flex flex-col leading-tight">
      <span class="text-sm font-semibold text-foreground">
        ${escapeHtml(user.name)}
      </span>
      <span class="font-mono text-[10px] text-muted-foreground">
        @${escapeHtml(user.username)}
      </span>
    ${user.bio 
      ? `<p class="mt-3 line-clamp-3 text-sm leading-6 text-muted-foreground">${user.bio}</p>` 
      : ''}    
    </div>
  </div>
`,
    )
    .join('');

  const rect = textarea.getBoundingClientRect();

  dropdown.style.position = 'absolute';
  dropdown.style.top = `${rect.bottom}px`;
  dropdown.style.left = `${rect.left}px`;

  dropdown.classList.remove('hidden');
  dropdown.currentTextarea = textarea;
};

const handleMentionInput = async (event) => {
  const textarea = event.target;

  if (
    !(textarea instanceof HTMLTextAreaElement) ||
    !textarea.matches('textarea[name="content"]')
  ) {
    return;
  }

  const cursor = textarea.selectionStart;
  const match = textarea.value.slice(0, cursor).match(/@([\w][\w.-]{1,})$/);

  if (!match) {
    hideMentionDropdown();
    return;
  }

  const query = match[1];

  mentionController?.abort();
  mentionController = new AbortController();

  try {
    const users = await searchUsers(query, {
      signal: mentionController.signal,
    });

    if (!textarea.value.slice(0, cursor).endsWith(`@${query}`)) return;

    showMentionDropdown(users, textarea);
  } catch (error) {
    if (error.name === 'AbortError') return;

    console.error(error);
  }
};

const handleMentionClick = (event) => {
  if (!(event.target instanceof Element)) return;

  const item = event.target.closest('.mention-item');

  if (!item) return;

  const textarea = getDropdown()?.currentTextarea;

  if (!textarea) return;

  const username = item.dataset.username;
  const cursor = textarea.selectionStart;
  const value = textarea.value;

  textarea.value =
    value.slice(0, cursor).replace(/@[\w.-]*$/, '') +
    `@[${username}]` +
    value.slice(cursor);

  textarea.focus();
  hideMentionDropdown();
};

const handleDocumentClick = (event) => {
  if (!(event.target instanceof Element)) return;

  if (
    !event.target.closest('#mention-dropdown') &&
    !event.target.matches('textarea[name="content"]')
  ) {
    hideMentionDropdown();
  }
};

export const initMention = () => {
  document.body.addEventListener('input', handleMentionInput);
  document.body.addEventListener('click', handleMentionClick);
  document.addEventListener('click', handleDocumentClick);
};
