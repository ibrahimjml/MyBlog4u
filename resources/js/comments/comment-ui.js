import { initCommentModel } from './comment-model';

const SPINNER = '<i class="fas fa-spinner fa-spin"></i>';
const TARGET_SELECTOR = '.comment, .reply';

export const updateCommentCount = (increment = 0) => {
  const counter = document.getElementById('comment-count-number');

  if (!counter) return;

  const current = Number.parseInt(counter.dataset.count, 10) || 0;
  const next = Math.max(0, current + increment);

  counter.dataset.count = String(next);
  counter.textContent = `(${next})`;
};

export const errorMessage = (error, fallback = 'Something went wrong.') =>
  error?.data?.errors?.content?.[0] ??
  error?.data?.error ??
  error?.data?.message ??
  error?.message ??
  fallback;

export const withButtonLoading = async (button, task) => {
  if (!button) return task();

  const originalText = button.textContent;

  button.innerHTML = SPINNER;
  button.disabled = true;

  try {
    return await task();
  } finally {
    button.textContent = originalText;
    button.disabled = false;
  }
};

const replyLabel = (count, action) =>
  `${action} ${count} repl${count === 1 ? 'y' : 'ies'}`;

const closeCommentModels = (keep = null) => {
  document.querySelectorAll('.commentmodel').forEach((model) => {
    if (model !== keep) model.classList.add('hidden');
  });
};

const handleMenuClick = (target) => {
  const trigger = target.closest('.opencommentmodel-btn');

  if (!trigger) {
    if (!target.closest('.commentmodel')) closeCommentModels();
    return false;
  }

  const block = trigger.closest(TARGET_SELECTOR);
  const model = block?.querySelector('.commentmodel');

  if (!model) return true;

  const shouldOpen = model.classList.contains('hidden');

  closeCommentModels();
  model.classList.toggle('hidden', !shouldOpen);

  return true;
};

const handleFormToggle = (target, buttonClass, formClass) => {
  const button = target.closest(`.${buttonClass}`);

  if (!button) return false;

  const form = button.closest(TARGET_SELECTOR)?.querySelector(`.${formClass}`);

  form?.classList.toggle('hidden');

  return true;
};

const handleShowReplies = (target) => {
  const button = target.closest('.show-all');

  if (!button) return;

  const content = button.closest('.comment')?.querySelector('.reply-content');
  const count = Number.parseInt(button.dataset.replyCount, 10);

  if (!content || Number.isNaN(count)) return;

  const shouldShow = content.classList.contains('hidden');

  content.classList.toggle('hidden', !shouldShow);
  button.textContent = replyLabel(count, shouldShow ? 'hide' : 'view');
};

const handleNestedReplies = (target) => {
  const button = target.closest('.view-all');

  if (!button) return;

  const content = button.closest('.reply')?.querySelector('.nested-replies');
  const count = Number.parseInt(button.getAttribute('reply-replies-count'), 10);

  if (!content || Number.isNaN(count)) return;

  const shouldShow = content.classList.contains('hidden');

  content.classList.toggle('hidden', !shouldShow);
  button.textContent = replyLabel(count, shouldShow ? 'hide' : 'view');
};

export const initCommentUi = () => {
  initCommentModel();

  document.body.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const target = event.target;

    if (handleMenuClick(target)) return;
    if (handleFormToggle(target, 'reply-btn', 'reply-form')) return;
    if (handleFormToggle(target, 'edit-btn', 'edit-form')) return;

    handleShowReplies(target);
    handleNestedReplies(target);
  });
};
