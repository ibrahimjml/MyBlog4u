import { request } from '../components/fetch';
import { notify } from '../components/display-error';

const initLogin = () => {
  const loginForm = document.getElementById('recaptcha');

  if (!loginForm) {
    return;
  }

  const submitButton = loginForm.querySelector('button[type="submit"]');

  loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    const login = loginForm.querySelector('#login')?.value.trim();
    const password = loginForm.querySelector('#password')?.value;
    const remember = loginForm.querySelector('#remember')?.checked ?? false;

    if (!login || !password) {
      return;
    }

    submitButton.disabled = true;
    const originalLabel = submitButton.textContent;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    try {
      const data = await request(loginForm.action, {
        method: 'POST',
        body: { login, password, remember },
      });

      if (data?.redirect) {
        window.location.assign(data.redirect);
        if (!data.require_2fa) {
          notify('success', data.message);
        }
        return;
      }

      window.location.reload();
    } catch (error) {
      const message =
        error.data?.message ||
        Object.values(error.data?.errors || {})?.flat()?.[0] ||
        error.message ||
        'Login failed.';
      notify('error', message);
    } finally {
      loginForm.reset();
      submitButton.disabled = false;
      submitButton.textContent = originalLabel;
    }
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initLogin);
} else {
  initLogin();
}
