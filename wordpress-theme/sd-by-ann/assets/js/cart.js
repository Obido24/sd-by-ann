const sdByAnnCartStart = () => {
  'use strict';
  const page = document.querySelector('.sd-cart-page');
  const data = window.wp?.data;
  const cartStore = window.wc?.wcBlocksData?.cartStore;
  const formatPrice = window.wc?.priceFormat?.formatPrice;
  if (!page || !data || !cartStore || !formatPrice) return;

  const sync = () => {
    const summary = page.querySelector('.wp-block-woocommerce-cart-order-summary-block');
    if (!summary) return;
    const heading = summary.querySelector('.wc-block-cart__totals-title');
    if (heading && heading.textContent !== 'Order Summary') heading.textContent = 'Order Summary';

    const totals = data.select(cartStore).getCartData()?.totals;
    if (!totals) return;
    let subtotal = summary.querySelector('.sd-cart-subtotal');
    if (!subtotal) {
      subtotal = document.createElement('div');
      subtotal.className = 'sd-cart-subtotal';
      subtotal.innerHTML = '<span>Subtotal</span><strong></strong>';
      heading?.insertAdjacentElement('afterend', subtotal);
    }
    const amount = formatPrice(totals.total_items, totals);
    if (subtotal.querySelector('strong').textContent !== amount) subtotal.querySelector('strong').textContent = amount;

    let notice = summary.querySelector('.sd-cart-delivery-note');
    if (!notice) {
      notice = document.createElement('p');
      notice.className = 'sd-cart-delivery-note';
      notice.textContent = 'Delivery options and applicable fees will be confirmed before order completion.';
      const footer = summary.querySelector('.wc-block-components-totals-footer-item');
      footer?.parentElement?.insertBefore(notice, footer);
    }
    const totalLabel = summary.querySelector('.wc-block-components-totals-footer-item .wc-block-components-totals-item__label');
    const beforeDelivery = totals.total_shipping === null && Number(totals.total_tax) === 0 && Number(totals.total_fees) === 0;
    const label = beforeDelivery ? 'Total before delivery' : 'Estimated total';
    if (totalLabel && totalLabel.textContent !== label) totalLabel.textContent = label;
  };

  let pending = false;
  const schedule = () => {
    if (pending) return;
    pending = true;
    requestAnimationFrame(() => { pending = false; sync(); });
  };
  new MutationObserver(schedule).observe(page, { childList: true, characterData: true, subtree: true });
  data.subscribe(schedule, cartStore);
  schedule();
};

if (document.readyState === 'complete') sdByAnnCartStart();
else window.addEventListener('load', sdByAnnCartStart, { once: true });
