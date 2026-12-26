import { request } from '../components/fetch';
import { notify } from '../components/display-error';
import { createPhoneInput, detectCountry, appendPhoneData } from '../phone-intl-tel';

const showErrors = (form, errors) => {
  Object.entries(errors).forEach(([field, messages]) => {
    const errorElement = form.querySelector(`[data-error-for="${field}"]`);
    const input = form.querySelector(`[name="${field}"]`);

    if (input) {
      input.classList.remove('border-border');
      input.classList.add('border-destructive');
    }

    if (errorElement) {
      const message = Array.isArray(messages) ? messages[0] : messages;
      errorElement.textContent = message;
      errorElement.classList.remove('hidden');
    }
  });
};

const clearErrors = (form) => {
  form.querySelectorAll('[data-error-for]').forEach((element) => {
    element.textContent = '';
    element.classList.add('hidden');
  });

  form.querySelectorAll('input, textarea, select').forEach((input) => {
    input.classList.remove('border-destructive');
    input.classList.add('border-border');
  });
};

const showFailure = (message) => {
  if (window.toastr) {
    notify('error', message);
  } else {
    alert(message);
  }
};

const initRegister = () => {
  const registerForm = document.getElementById('registerForm');

  if (!registerForm) {
    return;
  }

  const submitButton = registerForm.querySelector('button[type="submit"]');
  const phoneInputField = registerForm.querySelector('#phone');
  const phoneInput = createPhoneInput(phoneInputField);

  detectCountry(phoneInput);

  registerForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearErrors(registerForm);

    submitButton.disabled = true;
    const originalLabel = submitButton.textContent;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    try {
      appendPhoneData(registerForm, phoneInputField, phoneInput);

      const data = await request(registerForm.action, {
        method: 'POST',
        body: new FormData(registerForm),
      });

      if (window.toastr) {
        notify('success', data?.message || 'Registered successfully.');
      }

      registerForm.reset();
      clearErrors(registerForm);

      window.location.assign(data?.redirect || '/login');
    } catch (error) {
      if (error.status === 422 && error.data?.errors) {
        showErrors(registerForm, error.data.errors);
        return;
      }

      const message =
        error.data?.message ||
        Object.values(error.data?.errors || {})?.flat()?.[0] ||
        error.message ||
        'Registration failed.';
      showFailure(message);
    } finally {
      registerForm.reset();
      submitButton.disabled = false;
      submitButton.textContent = originalLabel;
    }
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initRegister);
} else {
  initRegister();
}
