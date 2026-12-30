document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
  }));
  const toggle = document.querySelector('[data-mobile-toggle]');
  if (toggle) toggle.addEventListener('click', () => document.querySelector('[data-mobile-menu]')?.classList.toggle('menu-open'));
  document.querySelectorAll('[data-file-input]').forEach(input => input.addEventListener('change', () => {
    const target = document.querySelector(input.dataset.fileInput);
    if (target) target.textContent = `${input.files.length} ملف محدد`;
  }));
});
