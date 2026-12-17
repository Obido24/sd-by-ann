(function () {
  'use strict';
  if (!window.wp?.data || !window.wc?.wcBlocksData?.cartStore) return;

  const store = window.wc.wcBlocksData.cartStore;
  let lastCount = null;
  const sync = () => {
    const count = window.wp.data.select(store).getCartData()?.itemsCount;
    if (!Number.isInteger(count) || count < 0 || count === lastCount) return;
    lastCount = count;
    document.querySelectorAll('[data-cart-count]').forEach(badge => { badge.textContent = String(count); });
  };
  window.wp.data.subscribe(sync, store);
  sync();
})();
