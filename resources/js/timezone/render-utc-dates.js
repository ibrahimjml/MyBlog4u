export const renderUtcDates = ({ formatDateTime }) => {
  document.querySelectorAll('[data-datetime-utc]').forEach((element) => {
    const date = new Date(element.dataset.datetimeUtc);

    if (!Number.isNaN(date.getTime())) {
      element.textContent = formatDateTime(date);
    }
  });
};
