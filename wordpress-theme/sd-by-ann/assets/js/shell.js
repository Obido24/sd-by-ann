(function () {
  'use strict';
  const overlay = document.querySelector('[data-overlay]');
  const panels = document.querySelectorAll('.panel[id]');
  const triggers = document.querySelectorAll('[data-open]');
  let lastTrigger = null;
  let openPanel = null;
  function close() {
    if (!openPanel) return;
    openPanel.classList.remove('active');
    openPanel.setAttribute('aria-hidden', 'true');
    openPanel.inert = true;
    overlay.hidden = true;
    document.body.classList.remove('shell-locked');
    triggers.forEach(button => button.setAttribute('aria-expanded', 'false'));
    openPanel = null;
    if (lastTrigger && lastTrigger.isConnected) lastTrigger.focus();
  }
  function show(id, trigger) {
    if (openPanel) close();
    const panel = document.getElementById(id === 'nav' ? 'mobile-nav' : 'site-search');
    if (!panel) return;
    lastTrigger = trigger;
    openPanel = panel;
    panel.inert = false;
    panel.setAttribute('aria-hidden', 'false');
    panel.classList.add('active');
    overlay.hidden = false;
    document.body.classList.add('shell-locked');
    trigger.setAttribute('aria-expanded', 'true');
    (id === 'search' ? panel.querySelector('input') : panel.querySelector('[data-close]')).focus();
  }
  triggers.forEach(button => button.addEventListener('click', () => show(button.dataset.open, button)));
  document.querySelectorAll('[data-close]').forEach(button => button.addEventListener('click', close));
  if (overlay) overlay.addEventListener('click', close);
  document.addEventListener('keydown', event => {
    if (!openPanel) return;
    if (event.key === 'Escape') { close(); return; }
    if (event.key !== 'Tab') return;
    const focusable = [...openPanel.querySelectorAll('a[href],button:not([disabled]),input:not([disabled])')].filter(el => el.getClientRects().length);
    if (!focusable.length) return;
    const first = focusable[0], last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
  });
  const mobile = window.matchMedia('(max-width: 600px)');
  function syncFooter() {
    document.querySelectorAll('[data-footer-toggle]').forEach(button => {
      const panel = document.getElementById(button.getAttribute('aria-controls'));
      button.disabled = !mobile.matches;
      button.setAttribute('aria-expanded', String(!mobile.matches));
      panel.hidden = mobile.matches;
    });
  }
  syncFooter();
  mobile.addEventListener('change', syncFooter);
  document.querySelectorAll('[data-footer-toggle]').forEach(button => button.addEventListener('click', () => {
    const panel = document.getElementById(button.getAttribute('aria-controls'));
    const next = button.getAttribute('aria-expanded') !== 'true';
    button.setAttribute('aria-expanded', String(next));
    panel.hidden = !next;
  }));
  window.matchMedia('(min-width: 1025px)').addEventListener('change', event => { if (event.matches) close(); });
  const backToTop = document.querySelector('.back-to-top');
  if (backToTop) {
    let pending = false;
    const sync = () => {
      pending = false;
      if (window.scrollY < 480 || document.body.classList.contains('shell-locked')) { backToTop.hidden = true; return; }
      backToTop.hidden = false;
      const box = backToTop.getBoundingClientRect();
      const interactive = document.querySelectorAll('a[href],button,input,select,textarea');
      backToTop.hidden = [...interactive].some(element => {
        if (element === backToTop || element.disabled) return false;
        const rect = element.getBoundingClientRect();
        return rect.width > 0 && rect.height > 0 && rect.left < box.right && rect.right > box.left && rect.top < box.bottom && rect.bottom > box.top;
      });
    };
    window.addEventListener('scroll', () => { if (!pending) { pending = true; requestAnimationFrame(sync); } }, { passive: true });
    sync();
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' }));
  }
})();
