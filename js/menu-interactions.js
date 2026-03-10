const setupMenuProductDetails = () => {
  const toggles = document.querySelectorAll('.menu-product__toggle');
  if (!toggles.length) {
    return;
  }

  toggles.forEach((toggle) => {
    const targetId = toggle.getAttribute('aria-controls');
    if (!targetId) {
      return;
    }

    const details = document.getElementById(targetId);
    if (!details) {
      return;
    }

    const card = toggle.closest('.menu-list__item');

    toggle.addEventListener('click', () => {
      const isOpen = toggle.getAttribute('aria-expanded') === 'true';
      const nextState = !isOpen;

      toggle.setAttribute('aria-expanded', String(nextState));
      details.hidden = !nextState;

      const icon = toggle.querySelector('.menu-product__toggle-icon');
      if (icon) {
        icon.textContent = nextState ? '−' : '+';
      }

      if (card) {
        card.classList.toggle('is-open', nextState);
      }
    });
  });
};

document.addEventListener('DOMContentLoaded', () => {
  setupMenuProductDetails();
});
