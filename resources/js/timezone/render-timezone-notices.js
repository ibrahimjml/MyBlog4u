export const renderTimezoneNotices = ({ timezone, formatCurrentTime }) => {
  const nameElements = document.querySelectorAll('[data-timezone-name]');
  const nowElements = document.querySelectorAll('[data-timezone-now]');

  if (!nameElements.length && !nowElements.length) {
    return;
  }

  const now = new Date();

  nameElements.forEach((element) => {
    element.textContent = timezone;
  });

  nowElements.forEach((element) => {
    element.textContent = formatCurrentTime(now);
  });
};
