import { normalizeAmbienteCode } from './storage.js';
import { validateForm, clearFormErrors, setFieldError } from './validation.js';

export const $ = (selector, root = document) => root.querySelector(selector);
export const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

let toastTimer = null;

export function showToast(message) {
  const toastEl = $('#toast');
  if (!toastEl) return;

  toastEl.textContent = message;
  toastEl.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toastEl.classList.remove('show'), 3500);
}

export function applyStatusBadge(el, label) {
  if (!el) return;
  el.classList.remove('bg-success', 'bg-warning', 'bg-danger');

  if (['Resuelta', 'Disponible', 'Activo', 'Baja'].includes(label)) {
    el.classList.add('bg-success');
  } else if (['Alta', 'Con Novedad', 'Cerrado', 'Inactivo'].includes(label)) {
    el.classList.add('bg-danger');
  } else {
    el.classList.add('bg-warning');
  }
}

export function fillTemplateFields(fragment, record) {
  Object.entries(record).forEach(([key, value]) => {
    const target = $(`[data-f="${key}"]`, fragment);
    if (target) target.textContent = value;
  });
}

export function renderTable(tbodySelector, templateSelector, items, buildRow, colCount, query = '') {
  const tbody = $(tbodySelector);
  const template = $(templateSelector);
  if (!tbody || !template) return;

  tbody.replaceChildren();

  if (!items.length) {
    const emptyTpl = $('#tpl-vacio');
    if (!emptyTpl) return;
    const emptyFrag = emptyTpl.content.cloneNode(true);
    $('td', emptyFrag).colSpan = colCount;
    $('.msg', emptyFrag).textContent = `No hay resultados${query ? ` para «${query}»` : '.'}`;
    tbody.append(emptyFrag);
    return;
  }

  items.forEach(item => {
    const frag = template.content.cloneNode(true);
    buildRow(frag, item);
    tbody.append(frag);
  });
}

export function openDialog(dialogId, { ref = '', values = {}, ambientes = [], onSubmit } = {}) {
  const dialog = $(`#${dialogId}`);
  if (!dialog) return;

  const form = $('form', dialog);
  const refEl = $('.ref', dialog);
  if (refEl) refEl.textContent = ref;

  form.reset();
  clearFormErrors(form);

  $$('select[data-fuente="ambientes"]', form).forEach(select => {
    select.length = 1;
    ambientes.forEach(amb => {
      select.add(new Option(amb.num, normalizeAmbienteCode(amb.num)));
    });
  });

  Object.entries(values).forEach(([key, val]) => {
    if (form.elements[key]) {
      form.elements[key].value = val ?? '';
    }
  });

  form.onsubmit = event => {
    event.preventDefault();
    const validData = validateForm(form);
    if (!validData) return;

    const fieldError = onSubmit ? onSubmit(validData) : null;
    if (fieldError && form.elements[fieldError.campo]) {
      const targetField = form.elements[fieldError.campo];
      setFieldError(targetField, fieldError.msg);
      targetField.focus();
      return;
    }

    dialog.close();
  };

  dialog.showModal();
}

export function setupDialogBackdropClose() {
  document.addEventListener('click', event => {
    const closeBtn = event.target.closest('[data-close]');
    if (closeBtn) {
      closeBtn.closest('dialog')?.close();
      return;
    }

    if (event.target.matches('dialog')) {
      const rect = event.target.getBoundingClientRect();
      const clickedOutside = event.clientX < rect.left
        || event.clientX > rect.right
        || event.clientY < rect.top
        || event.clientY > rect.bottom;
      if (clickedOutside) event.target.close();
    }
  });
}