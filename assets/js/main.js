document.addEventListener('DOMContentLoaded', () => {
  // mobile menu
  const t = document.getElementById('menuToggle'), n = document.getElementById('mainNav');
  if (t && n) t.addEventListener('click', () => n.classList.toggle('open'));
  // confirm dialogs: <form data-confirm="Are you sure?">
  document.querySelectorAll('form[data-confirm]').forEach(f =>
    f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
  // prompt dialogs: <form data-prompt="Cost?"> fills hidden input[name=cost]
  document.querySelectorAll('form[data-prompt]').forEach(f =>
    f.addEventListener('submit', e => {
      const v = prompt(f.dataset.prompt, '0');
      if (v === null) return e.preventDefault();
      f.querySelector('input[name=cost]').value = v;
    }));
  // auto-hide alerts
  setTimeout(() => document.querySelectorAll('.alert').forEach(a => a.style.display = 'none'), 6000);
});
