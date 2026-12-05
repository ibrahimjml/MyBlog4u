import { injectTimezoneFields } from './inject-timezone-fields.js';
import { rememberTimezone } from './remember-timezone.js';
import { renderTimezoneNotices } from './render-timezone-notices.js';
import { renderUtcDates } from './render-utc-dates.js';

export const timezone =
  (typeof Intl !== 'undefined' && Intl.DateTimeFormat().resolvedOptions().timeZone) || 'UTC';

export const pad = (value) => String(value).padStart(2, '0');

export const toLocalInputValue = (date) => {
  const value = date instanceof Date ? date : new Date(date);

  if (Number.isNaN(value.getTime())) {
    return '';
  }

  return `${value.getFullYear()}-${pad(value.getMonth() + 1)}-${pad(value.getDate())}T${pad(value.getHours())}:${pad(value.getMinutes())}`;
};

export const formatCurrentTime = (date) => {
  const time = new Intl.DateTimeFormat('en-US', {
    hour: 'numeric',
    minute: '2-digit',
    hour12: true,
  }).format(date);

  const day = new Intl.DateTimeFormat('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric',
  }).format(date);

  return `${time} on ${day}`;
};

export const formatDateTime = (date) =>
  new Intl.DateTimeFormat('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    hour: 'numeric',
    minute: '2-digit',
    hour12: true,
  }).format(date);

export const setInputFromUtc = (input, utc) => {
  if (!input) {
    return;
  }

  input.value = utc ? toLocalInputValue(new Date(utc)) : '';
};

export const onReady = (callback) => {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', callback);
  } else {
    callback();
  }
};

if (typeof window !== 'undefined') {
  window.AppTimezone = {
    timezone,
    toLocalInputValue,
    setInputFromUtc,
  };
}

onReady(() => {
  rememberTimezone({ timezone });
  renderTimezoneNotices({ timezone, formatCurrentTime });
  renderUtcDates({ formatDateTime });
  injectTimezoneFields({ timezone, toLocalInputValue });
});
