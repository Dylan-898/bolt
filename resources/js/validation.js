const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

export function setFieldError(field, message) {
  const errorEl = $(`#error-${field.id}`);
  if (errorEl) errorEl.textContent = message;

  const hasError = Boolean(message);
  field.setAttribute('aria-invalid', String(hasError));
  field.classList.toggle('invalid', hasError);
  return !hasError;
}

export function clearFormErrors(form) {
  $$('.error-message', form).forEach(el => { el.textContent = ''; });
  $$('.invalid', form).forEach(field => {
    field.classList.remove('invalid');
    field.removeAttribute('aria-invalid');
  });
}

export function getFieldErrorMessage(field) {
  const { validity } = field;

  if (validity.valueMissing || (field.required && !field.value.trim())) {
    return 'Este campo es obligatorio.';
  }
  if (validity.typeMismatch || validity.patternMismatch) {
    return field.dataset.msg || 'Formato no válido.';
  }
  if (validity.tooShort) {
    return `Mínimo ${field.minLength} caracteres.`;
  }
  if (validity.rangeUnderflow || validity.rangeOverflow) {
    return `Ingrese un valor entre ${field.min} y ${field.max}.`;
  }
  return '';
}

export function validateForm(form) {
  let firstInvalidField = null;

  $$('input, select, textarea', form).forEach(field => {
    const message = getFieldErrorMessage(field);
    const isValid = setFieldError(field, message);
    if (!isValid && !firstInvalidField) {
      firstInvalidField = field;
    }
  });

  if (firstInvalidField) {
    firstInvalidField.focus();
    return null;
  }

  return Object.fromEntries(
    [...new FormData(form)].map(([key, value]) => [key, String(value).trim()])
  );
}