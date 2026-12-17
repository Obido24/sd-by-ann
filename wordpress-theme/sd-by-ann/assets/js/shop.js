(() => {
  'use strict';
  const shop = document.querySelector('.sd-shop');
  const form = document.querySelector('[data-shop-form]');
  const filters = document.querySelector('[data-shop-filters]');
  const toggle = document.querySelector('[data-filter-toggle]');
  if (!shop || !form || !filters || !toggle) return;
  shop.classList.add('shop-enhanced');
  toggle.addEventListener('click', () => {
    const expanded = toggle.getAttribute('aria-expanded') !== 'true';
    filters.classList.toggle('open', expanded);
    toggle.setAttribute('aria-expanded', String(expanded));
  });
  form.addEventListener('change', event => {
    if (event.target.matches('input[type=checkbox],input[type=radio],select[name=sort]')) form.requestSubmit();
  });
})();
