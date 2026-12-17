(function () {
  'use strict';
  const form = document.querySelector('[data-newsletter]');
  if (!form || !window.fetch || !window.AbortController) return;
  const email = form.querySelector('input[type="email"]');
  const button = form.querySelector('button[type="submit"]');
  const status = form.closest('.newsletter').querySelector('[data-status]');
  let pending = false;

  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (pending || !form.reportValidity()) return;
    email.value = email.value.trim();
    if (!form.reportValidity()) return;
    pending = true;
    button.disabled = true;
    button.textContent = 'Joining…';
    form.setAttribute('aria-busy', 'true');
    status.textContent = 'Sending your signup request…';
    const controller = new AbortController();
    const timeout = window.setTimeout(() => controller.abort(), 15000);
    try {
      // Public site ID only. Consent is requested for email marketing only.
      const response = await fetch('https://a.klaviyo.com/client/subscriptions/?company_id=' + encodeURIComponent(form.elements.a.value), {
        method: 'POST',
        credentials: 'omit',
        headers: { 'Content-Type': 'application/vnd.api+json', 'Accept': 'application/vnd.api+json', 'revision': '2026-07-15' },
        signal: controller.signal,
        body: JSON.stringify({ data: {
          type: 'subscription',
          attributes: { custom_source: 'SD Letter homepage signup', profile: { data: {
            type: 'profile', attributes: { email: email.value, subscriptions: { email: { marketing: { consent: 'SUBSCRIBED' } } } }
          } } },
          relationships: { list: { data: { type: 'list', id: form.elements.g.value } } }
        } })
      });
      if (response.status !== 202) {
        status.textContent = response.status === 429
          ? 'Please wait a moment before trying again.'
          : 'We could not process your signup. Please try again or use the signup page below.';
        return;
      }
      status.textContent = 'Thank you. Check your email to confirm your subscription. If you already subscribe, you may not receive another confirmation.';
      form.reset();
    } catch (error) {
      status.textContent = 'We could not confirm your signup. Please check your connection, try again or use the signup page below.';
    } finally {
      window.clearTimeout(timeout);
      pending = false;
      button.disabled = false;
      button.textContent = 'Join';
      form.removeAttribute('aria-busy');
    }
  });
})();
