const UTILS_SCRIPT =
  'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js';
const GEO_URL = 'https://get.geojs.io/v1/ip/geo.json';

export const createPhoneInput = (field) => {
  if (!field || typeof window.intlTelInput !== 'function') {
    return null;
  }

  return (
    window.intlTelInputGlobals?.getInstance?.(field) ||
    window.intlTelInput(field, { utilsScript: UTILS_SCRIPT })
  );
};

export const detectCountry = async (phoneInput) => {
  if (!phoneInput) {
    return;
  }

  try {
    const response = await fetch(GEO_URL);
    const data = await response.json();

    if (data?.country_code) {
      phoneInput.setCountry(data.country_code);
    }
  } catch (error) {
    console.error('Error fetching location:', error);
  }
};

export const appendPhoneData = (form, field, phoneInput) => {
  if (!form || !field || !phoneInput) {
    return;
  }

  const countryCodeInput =
    form.querySelector('input[name="country_code"]') || document.createElement('input');

  countryCodeInput.type = 'hidden';
  countryCodeInput.name = 'country_code';
  countryCodeInput.value = phoneInput.getSelectedCountryData()?.dialCode || '';

  if (!countryCodeInput.parentElement) {
    form.appendChild(countryCodeInput);
  }

  field.value = phoneInput.getNumber();
};

export const initPhoneIntlTel = ({ formSelector = '#phone-form', fieldSelector = '#phone' } = {}) => {
  const field = document.querySelector(fieldSelector);
  const form = document.querySelector(formSelector);

  if (!field || !form) {
    return null;
  }

  const phoneInput = createPhoneInput(field);

  if (!phoneInput) {
    return null;
  }

  detectCountry(phoneInput);

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    appendPhoneData(form, field, phoneInput);
    form.submit();
  });

  return phoneInput;
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => initPhoneIntlTel());
} else {
  initPhoneIntlTel();
}
