(() => {
  'use strict';
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reduced.matches || !('IntersectionObserver' in window)) return;
  const selectors = [
    '.hero__content', '.section-head', '.editorial__copy', '.signature__copy',
    '.style-grid', '.values', '.social-grid', '.home .product-grid',
    '.sd-shop .page-hero .container', '.sd-shop .shop-toolbar',
    '.sd-shop .product-card', '.sd-product .gallery',
    '.sd-product .product-info', '.sd-product .product-related',
    '.content-page article', '.sd-story .page-hero .container',
    '.sd-story .story-grid', '.sd-story .story-detail',
    '.sd-contact .page-hero .container', '.sd-contact .contact-grid',
    '.sd-cart-hero .container',
    '.sd-checkout-hero .container'
  ];
  const elements = [...new Set(selectors.flatMap(selector => [...document.querySelectorAll(selector)]))];
  if (!elements.length) return;
  let ready = false;
  const pending = new Set();
  const reveal = element => {
    element.classList.add('motion-visible');
    observer.unobserve(element);
  };
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      if (ready) reveal(entry.target);
      else pending.add(entry.target);
    });
  }, {rootMargin: '0px 0px -32px 0px', threshold: 0.04});
  const initiallyVisible = [];
  elements.forEach(element => {
    element.classList.add('motion-enter');
    if (element.getBoundingClientRect().top < window.innerHeight * 0.9) {
      initiallyVisible.push(element);
    } else {
      observer.observe(element);
    }
    element.addEventListener('focusin', () => {
      reveal(element);
    }, {once:true});
  });
  document.documentElement.classList.add('motion-enabled');
  // Commit the hidden style while transitions are disabled. Otherwise the
  // browser can treat the first style calculation as a fade *out* on load.
  getComputedStyle(elements[0]).opacity;
  // Establish a painted hidden state before revealing elements in the first viewport.
  // The preparation state also prevents below-fold content from fading out on load.
  requestAnimationFrame(() => {
    document.documentElement.classList.add('motion-ready');
    requestAnimationFrame(() => {
      ready = true;
      [...initiallyVisible, ...pending].forEach(reveal);
      pending.clear();
    });
  });
  reduced.addEventListener('change', event => {
    if (!event.matches) return;
    elements.forEach(element => element.classList.add('motion-visible'));
    observer.disconnect();
  }, {once:true});
})();
