document.getElementById('themeBtn')?.addEventListener('click', () => {
  const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
  document.documentElement.dataset.theme = next;
  document.cookie = 'theme=' + next + ';path=/;max-age=31536000';
});
document.querySelectorAll('[data-confirm]').forEach(el =>
  el.addEventListener('submit', ev => { if (!confirm(el.dataset.confirm)) ev.preventDefault(); }));
