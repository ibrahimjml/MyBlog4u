const setupScheduleInputs = ({ toLocalInputValue }) => {
  const now = new Date();

  document.querySelectorAll('[data-schedule-input]').forEach((input) => {
    const maxDays = parseInt(input.dataset.maxDays || '30', 10);
    const maxDate = new Date(now.getTime() + maxDays * 24 * 60 * 60 * 1000);

    input.min = toLocalInputValue(now);
    input.max = toLocalInputValue(maxDate);

    if (input.dataset.utc) {
      const stored = new Date(input.dataset.utc);

      if (!Number.isNaN(stored.getTime())) {
        input.value = toLocalInputValue(stored);
      }
    }

    const validate = () => {
      if (!input.value) {
        input.setCustomValidity('');

        return;
      }

      const selected = new Date(input.value);

      if (selected <= now) {
        input.setCustomValidity('The scheduled time must be in the future.');
      } else if (selected > maxDate) {
        input.setCustomValidity(`The scheduled time may not be more than ${maxDays} days from now.`);
      } else {
        input.setCustomValidity('');
      }
    };

    input.addEventListener('change', validate);
    input.addEventListener('input', validate);
  });
};

export const injectTimezoneFields = ({ timezone, toLocalInputValue }) => {
  setupScheduleInputs({ toLocalInputValue });

  document.querySelectorAll('form').forEach((form) => {
    if (!form.querySelector('[name="scheduled_at"]') || form.querySelector('[name="timezone"]')) {
      return;
    }

    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'timezone';
    input.value = timezone;
    form.appendChild(input);
  });
};
