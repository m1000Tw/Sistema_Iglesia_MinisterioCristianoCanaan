'use strict';
// Lista de asistencia: comportamiento separado de la presentación PHP/CSS.
document.querySelectorAll('.attendance-save-form').forEach(form => {
  const all = form.querySelector('[data-attendance-all]');
  const none = form.querySelector('[data-attendance-none]');
  const checks = () => Array.from(form.querySelectorAll('.attendance-toggle:not(:disabled)'));
  if (all) all.addEventListener('click', () => checks().forEach(item => { item.checked = true; }));
  if (none) none.addEventListener('click', () => checks().forEach(item => { item.checked = false; }));
});

const batchForm = document.getElementById('visitor-batch-form');
if (batchForm) {
  const rows = document.getElementById('visitor-rows');
  const template = document.getElementById('visitor-row-template');
  const add = batchForm.querySelector('[data-add-visitor]');
  const error = document.getElementById('visitor-form-error');
  let nextIndex = rows.querySelectorAll('[data-visitor-row]').length;

  function showError(message) {
    error.textContent = message;
    error.hidden = !message;
  }

  add.addEventListener('click', () => {
    if (rows.querySelectorAll('[data-visitor-row]').length >= 30) {
      showError('Puedes registrar como máximo 30 visitantes por envío.');
      return;
    }
    const holder = document.createElement('div');
    holder.innerHTML = template.innerHTML.replaceAll('__ROW__', String(nextIndex++));
    const row = holder.firstElementChild;
    rows.appendChild(row);
    row.querySelector('input').focus();
    showError('');
  });

  rows.addEventListener('click', e => {
    const remove = e.target.closest('[data-remove-visitor]');
    if (!remove) return;
    if (rows.querySelectorAll('[data-visitor-row]').length === 1) {
      remove.closest('[data-visitor-row]').querySelectorAll('input').forEach(input => { input.value = ''; input.required = false; });
      return;
    }
    remove.closest('[data-visitor-row]').remove();
    showError('');
  });

  batchForm.addEventListener('submit', e => {
    showError('');
    let completadas = 0;
    for (const row of rows.querySelectorAll('[data-visitor-row]')) {
      const inputs = Array.from(row.querySelectorAll('input'));
      const any = inputs.some(input => input.value.trim() !== '');
      row.querySelectorAll('[data-new-required]').forEach(input => { input.required = any; });
      if (any) {
        completadas++;
        const invalid = inputs.find(input => !input.checkValidity());
        if (invalid) {
          e.preventDefault();
          showError('Completa nombres, apellidos y edad válida en las filas que utilices.');
          invalid.reportValidity();
          invalid.focus();
          return;
        }
      }
    }
    if (completadas === 0) {
      e.preventDefault();
      showError('Completa al menos una fila antes de guardar.');
    }
  });
}
