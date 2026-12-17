(() => {
  'use strict';
  const root = document.querySelector('.sd-product');
  if (!root) return;
  const thumbs = [...root.querySelectorAll('[data-thumb]')];
  const main = root.querySelector('[data-main-image]');
  const frame = root.querySelector('[data-main-frame]');
  let active = 0;
  let imageChange = 0;
  function showImage(index) {
    active = (index + thumbs.length) % thumbs.length;
    const selected = thumbs[active];
    const change = ++imageChange;
    const animate = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    frame.className = `main-image main-image--${selected.dataset.role}`;
    if (animate) frame.classList.add('is-switching');
    main.src = selected.dataset.src;
    main.srcset = selected.dataset.srcset;
    main.sizes = selected.dataset.sizes;
    main.alt = selected.dataset.alt;
    if (animate) {
      const ready = typeof main.decode === 'function' ? main.decode().catch(() => {}) : Promise.resolve();
      ready.then(() => { if (change === imageChange) frame.classList.remove('is-switching'); });
    }
    thumbs.forEach((button, i) => {
      button.classList.toggle('active', i === active);
      button.setAttribute('aria-pressed', String(i === active));
    });
  }
  thumbs.forEach((button, i) => button.addEventListener('click', () => showImage(i)));
  root.querySelector('[data-prev]')?.addEventListener('click', () => showImage(active - 1));
  root.querySelector('[data-next]')?.addEventListener('click', () => showImage(active + 1));
  root.querySelectorAll('[data-accordion-toggle]').forEach(button => button.addEventListener('click', () => {
    const panel = document.getElementById(button.getAttribute('aria-controls'));
    const opening = button.getAttribute('aria-expanded') !== 'true';
    button.setAttribute('aria-expanded', String(opening));
    panel.hidden = !opening;
  }));

  const form = root.querySelector('form.variations_form');
  if (!form) return;
  const colour = form.querySelector('[name="sdbyann_colour"]');
  const size = form.querySelector('[name="attribute_pa_size"]');
  if (!colour || !size) return;
  const label = (text, id) => { const el = document.createElement('div'); el.className = 'option-title'; el.id = id; el.textContent = text; return el; };
  const makeGroup = (name, id) => { const group = document.createElement('div'); group.className = `option-group ${name}-group`; group.append(label(name === 'colour' ? 'Colour' : 'Select size', id)); return group; };
  const colourGroup = makeGroup('colour', 'product-colour-label');
  const colourValue = document.createElement('span'); colourValue.dataset.colourLabel = ''; colourValue.textContent = colour.selectedOptions[0]?.value ? `: ${colour.selectedOptions[0].textContent}` : '';
  colourGroup.firstChild.append(colourValue);
  const colourRow = document.createElement('div'); colourRow.className = 'choice-row colour-choices'; colourRow.setAttribute('role', 'group'); colourRow.setAttribute('aria-labelledby', 'product-colour-label');
  [...colour.options].filter(option => option.value).forEach(option => {
    const button = document.createElement('button'); button.type = 'button'; button.className = 'choice'; button.dataset.colour = option.value;
    button.innerHTML = `<span class="swatch" aria-hidden="true"></span><span></span>`;
    button.lastChild.textContent = option.textContent;
    button.firstChild.style.setProperty('--swatch', window.sdbyannColourMap?.[option.textContent.toLowerCase()] || '#a99b91');
    button.addEventListener('click', () => { colour.value = option.value; colour.dispatchEvent(new Event('change', {bubbles:true})); });
    colourRow.append(button);
  });
  colourGroup.append(colourRow);
  const colourError = document.createElement('p'); colourError.className = 'option-error'; colourError.id = 'colour-error'; colourError.setAttribute('aria-live', 'polite'); colourGroup.append(colourError);
  const sizeGroup = makeGroup('size', 'product-size-label');
  const sizeRow = document.createElement('div'); sizeRow.className = 'choice-row size-choices'; sizeRow.setAttribute('role', 'group'); sizeRow.setAttribute('aria-labelledby', 'product-size-label');
  [...size.options].filter(option => option.value).forEach(option => {
    const button = document.createElement('button'); button.type = 'button'; button.className = 'choice'; button.dataset.size = option.value; button.textContent = option.textContent;
    button.addEventListener('click', () => { size.value = option.value; size.dispatchEvent(new Event('change', {bubbles:true})); });
    sizeRow.append(button);
  });
  sizeGroup.append(sizeRow);
  const sizeAdjustment = document.createElement('p'); sizeAdjustment.className = 'size-adjustment'; sizeAdjustment.setAttribute('aria-live', 'polite'); sizeGroup.append(sizeAdjustment);
  const sizeError = document.createElement('p'); sizeError.className = 'option-error'; sizeError.id = 'size-error'; sizeError.setAttribute('aria-live', 'polite'); sizeGroup.append(sizeError);
  form.prepend(sizeGroup); form.prepend(colourGroup);
  function sync() {
    colourValue.textContent = colour.value ? `: ${colour.selectedOptions[0].textContent}` : '';
    colourRow.querySelectorAll('button').forEach(button => { const selected = button.dataset.colour === colour.value; button.classList.toggle('active', selected); button.setAttribute('aria-pressed', String(selected)); });
    sizeRow.querySelectorAll('button').forEach(button => { const selected = button.dataset.size === size.value; button.classList.toggle('active', selected); button.setAttribute('aria-pressed', String(selected)); });
    sizeRow.querySelectorAll('button').forEach(button => { button.disabled = !![...size.options].find(option => option.value === button.dataset.size)?.disabled; });
    if (colour.value) colourError.textContent = '';
    if (size.value) sizeError.textContent = '';
  }
  colour.addEventListener('change', sync); size.addEventListener('change', sync); sync();
  jQuery(form).on('woocommerce_update_variation_values', sync);
  form.classList.add('sd-product-enhanced');
  const qty = form.querySelector('input.qty');
  if (qty) {
    qty.setAttribute('aria-label', 'Quantity');
    const group = qty.closest('.quantity');
    const title = label('Quantity', 'quantity-label');
    const minus = document.createElement('button'); minus.type = 'button'; minus.textContent = '−'; minus.setAttribute('aria-label', 'Decrease quantity');
    const plus = document.createElement('button'); plus.type = 'button'; plus.textContent = '+'; plus.setAttribute('aria-label', 'Increase quantity');
    group.prepend(minus); group.append(plus); group.prepend(title); group.classList.add('qty');
    group.setAttribute('role', 'group'); group.setAttribute('aria-labelledby', 'quantity-label');
    minus.addEventListener('click', () => { qty.value = Math.max(Number(qty.min) || 1, (Number(qty.value) || 1) - 1); qty.dispatchEvent(new Event('change', {bubbles:true})); });
    plus.addEventListener('click', () => { qty.value = Math.min(Number(qty.max) || Infinity, (Number(qty.value) || 0) + 1); qty.dispatchEvent(new Event('change', {bubbles:true})); });
  }
  const initialPrice = root.querySelector('[data-product-price]').innerHTML;
  const price = root.querySelector('[data-product-price]');
  const formatPrice = amount => `₦${Number(amount).toLocaleString('en-US', {maximumFractionDigits:0})}`;
  jQuery(form).on('found_variation', (event, variation) => {
    price.textContent = formatPrice(variation.display_price);
    const adjustment = window.sdbyannBasePrice === undefined ? 0 : Number(variation.display_price) - window.sdbyannBasePrice;
    sizeAdjustment.textContent = adjustment > 0 ? `Size ${size.value} includes a ${formatPrice(adjustment)} size adjustment.` : '';
  });
  jQuery(form).on('reset_data', () => { price.innerHTML = initialPrice; sizeAdjustment.textContent = ''; });
  const add = form.querySelector('.single_add_to_cart_button');
  if (add) add.textContent = 'Add to bag';
  form.addEventListener('submit', event => {
    let first = null;
    if (!colour.value) { colourError.textContent = 'Please choose a colour.'; first = colourRow.querySelector('button'); }
    if (!size.value) { sizeError.textContent = 'Please select a size before adding to bag.'; first ||= sizeRow.querySelector('button'); }
    if (qty && (!Number.isInteger(Number(qty.value)) || Number(qty.value) < Math.max(1, Number(qty.min) || 1))) { qty.setCustomValidity('Please enter a valid quantity.'); first ||= qty; }
    else qty?.setCustomValidity('');
    if (first) { event.preventDefault(); first.focus(); }
  });
})();
