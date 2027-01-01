const EASE_OUT_CUBIC = (t) => 1 - Math.pow(1 - t, 3);

const formatValue = (value, decimals) => {
  if (decimals > 0) {
    return value.toFixed(decimals);
  }

  return Math.round(value).toLocaleString();
};

const animateCounter = (element) => {
  const target = Number(element.dataset.countup);
  const decimals = Number(element.dataset.countupDecimals || 0);

  if (!Number.isFinite(target)) {
    return;
  }

  const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;

  if (reduceMotion) {
    element.textContent = formatValue(target, decimals);
    return;
  }

  const duration = 800;
  const start = performance.now();

  const tick = (now) => {
    const progress = Math.min((now - start) / duration, 1);
    const current = target * EASE_OUT_CUBIC(progress);

    element.textContent = formatValue(current, decimals);

    if (progress < 1) {
      requestAnimationFrame(tick);
    } else {
      element.textContent = formatValue(target, decimals);
    }
  };

  element.textContent = formatValue(0, decimals);
  requestAnimationFrame(tick);
};

const initCounters = () => {
  document.querySelectorAll('[data-countup]').forEach(animateCounter);
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initCounters);
} else {
  initCounters();
}
