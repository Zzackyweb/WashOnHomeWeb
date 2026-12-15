document.querySelector('.nav-toggle')?.addEventListener('click', (event) => {
  const button = event.currentTarget;
  const nav = document.querySelector('.main-nav');
  const open = nav.classList.toggle('is-open');
  button.setAttribute('aria-expanded', String(open));
});
document.querySelectorAll('[data-filter-form]').forEach((form) => {
  form.querySelectorAll('select').forEach((select) => select.addEventListener('change', () => form.requestSubmit()));
});
document.querySelectorAll('[data-track]').forEach((element) => {
  element.addEventListener('click', () => {
    const body = new URLSearchParams({event: element.dataset.track, partner: element.dataset.partner || ''});
    if (navigator.sendBeacon) navigator.sendBeacon('event.php', new Blob([body], {type: 'application/x-www-form-urlencoded'}));
    else fetch('event.php', {method: 'POST', body, keepalive: true});
  });
});
