const ajaxFormSelector = '[data-ajax-form]';

const getJson = async (response) => {
  const contentType = response.headers.get('content-type') || '';
  if (!contentType.includes('application/json')) {
    return null;
  }

  return response.json();
};

const setMessage = (form, message, type = 'success') => {
  // The message box may sit inside the form (admin) or just before it (reserve page).
  const target = form.querySelector('[data-form-message]')
    || (form.parentElement && form.parentElement.querySelector('[data-form-message]'));
  if (!target) {
    return;
  }

  if (!message) {
    target.innerHTML = '';
    target.hidden = true;
    return;
  }

  target.hidden = false;
  target.innerHTML = '';
  const messageBox = document.createElement('div');
  messageBox.className = type === 'error' ? 'error' : 'reservation-form__success';
  messageBox.setAttribute('role', 'status');
  messageBox.setAttribute('aria-live', 'polite');
  messageBox.textContent = message;
  target.appendChild(messageBox);
};

const clearFieldErrors = (form) => {
  form.querySelectorAll('[data-field-error-for]').forEach((node) => {
    node.textContent = '';
    node.hidden = true;
  });
};

const showFieldErrors = (form, errors = {}) => {
  Object.entries(errors).forEach(([fieldName, errorMessage]) => {
    const target = form.querySelector(`[data-field-error-for="${CSS.escape(fieldName)}"]`);
    if (!target) {
      return;
    }

    target.textContent = errorMessage;
    target.hidden = false;
  });
};

const refreshRegion = async (regionSelector, url) => {
  const region = document.querySelector(regionSelector);
  if (!region) {
    return;
  }

  const response = await fetch(url, {
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    }
  });

  const html = await response.text();
  const parser = new DOMParser();
  const documentFromResponse = parser.parseFromString(html, 'text/html');
  const replacement = documentFromResponse.querySelector(regionSelector);

  if (!replacement) {
    return;
  }

  region.replaceWith(replacement);
};

const handleAjaxLinkClick = async (event) => {
  const link = event.target.closest('a[data-ajax-link]');
  if (!link) {
    return;
  }

  const href = link.getAttribute('href');
  const regionSelector = link.getAttribute('data-ajax-region');
  if (!href || !regionSelector) {
    return;
  }

  event.preventDefault();
  await refreshRegion(regionSelector, new URL(href, window.location.href).toString());
  window.history.pushState({}, '', new URL(href, window.location.href).toString());
};

const handleFormSubmit = async (form) => {
  const method = (form.getAttribute('method') || 'GET').toUpperCase();
  const actionUrl = form.getAttribute('action') || window.location.href;
  const formData = new FormData(form);
  const headers = {
    'X-Requested-With': 'XMLHttpRequest'
  };

  clearFieldErrors(form);
  setMessage(form, '');

  if (method === 'GET') {
    const url = new URL(actionUrl, window.location.href);
    new FormData(form).forEach((value, key) => {
      url.searchParams.set(key, value.toString());
    });

    const regionSelector = form.getAttribute('data-ajax-region');
    if (regionSelector) {
      await refreshRegion(regionSelector, url.toString());
      window.history.pushState({}, '', url.toString());
    }

    return;
  }

  const response = await fetch(actionUrl, {
    method,
    body: formData,
    headers,
    credentials: 'same-origin'
  });

  const payload = await getJson(response);
  if (!payload) {
    return;
  }

  if (!payload.success) {
    showFieldErrors(form, payload.errors || {});
    setMessage(form, payload.message || 'Submission failed.', 'error');
    return;
  }

  if (payload.message) {
    setMessage(form, payload.message, 'success');
  }

  if (form.hasAttribute('data-ajax-reset-on-success')) {
    form.reset();
  }

  const redirectUrl = payload.redirect || form.getAttribute('data-ajax-redirect');
  if (redirectUrl) {
    window.location.assign(redirectUrl);
    return;
  }

  const regionSelector = form.getAttribute('data-ajax-region');
  if (regionSelector && payload.reloadRegion !== false) {
    await refreshRegion(regionSelector, window.location.href);
  }
};

document.addEventListener('submit', (event) => {
  const form = event.target.closest(ajaxFormSelector);
  if (!form) {
    return;
  }

  event.preventDefault();

  // Static snapshot (GitHub Pages): there is no PHP backend to receive the form.
  if (document.documentElement.hasAttribute('data-static-site')) {
    clearFieldErrors(form);
    const staticMessage = document.documentElement.lang === 'ro'
      ? 'Aceasta este versiunea statica a site-ului (GitHub Pages), unde PHP nu ruleaza. Rezervarile online functioneaza cand proiectul ruleaza pe un server PHP (php -S localhost:8000).'
      : 'This is the static preview of the site (GitHub Pages), where PHP does not run. Online reservations work when the project is served by PHP (php -S localhost:8000).';
    setMessage(form, staticMessage, 'success');
    return;
  }

  handleFormSubmit(form).catch(() => {
    setMessage(form, 'The request could not be completed.', 'error');
  });
});

document.addEventListener('click', (event) => {
  handleAjaxLinkClick(event).catch(() => {
  });
});
