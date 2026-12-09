const setupAtmosphereVideoAutoplay = () => {
  const video = document.querySelector('.atmosphere__video');
  if (!video) {
    return;
  }

  video.controls = false;
  video.removeAttribute('controls');
  video.setAttribute('muted', '');
  video.setAttribute('playsinline', '');
  video.setAttribute('autoplay', '');
  video.setAttribute('loop', '');
  video.muted = true;
  video.defaultMuted = true;
  video.autoplay = true;
  video.loop = true;
  video.playsInline = true;

  const tryPlay = () => {
    video.play().catch(() => {
    });
  };

  tryPlay();
  video.addEventListener('canplay', tryPlay, { once: true });
  video.addEventListener('loadeddata', tryPlay, { once: true });

  const retryEvents = ['pointerdown', 'touchstart', 'scroll', 'keydown'];
  retryEvents.forEach((eventName) => {
    window.addEventListener(eventName, tryPlay, { passive: true });
  });

  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      tryPlay();
    }
  });
};

const setupGalleryCarousel = () => {
  const carousel = document.querySelector('[data-gallery-carousel]');
  if (!carousel) {
    return;
  }

  const track = carousel.querySelector('.gallery__track');
  const nav = carousel.querySelector('.gallery__nav');
  if (!track || !nav) {
    return;
  }

  const originalPages = Array.from(track.children);
  const pageCount = originalPages.length;
  if (pageCount < 2) {
    return;
  }

  const firstClone = originalPages[0].cloneNode(true);
  const lastClone = originalPages[pageCount - 1].cloneNode(true);
  track.appendChild(firstClone);
  track.insertBefore(lastClone, track.firstChild);

  let index = 1;
  let intervalId = null;

  const dots = Array.from({ length: pageCount }, (_, dotIndex) => {
    const dot = document.createElement('button');
    dot.type = 'button';
    dot.className = 'gallery__dot';
    dot.setAttribute('aria-label', `Go to gallery page ${dotIndex + 1}`);
    dot.addEventListener('click', () => {
      goToSlide(dotIndex + 1);
      restartAutoplay();
    });
    nav.appendChild(dot);
    return dot;
  });

  const updateDots = () => {
    const realIndex = ((index - 1) % pageCount + pageCount) % pageCount;
    dots.forEach((dot, dotIndex) => {
      dot.classList.toggle('is-active', dotIndex === realIndex);
    });
  };

  const setTrackPosition = (withAnimation) => {
    track.style.transition = withAnimation
      ? 'transform 700ms cubic-bezier(0.22, 0.61, 0.36, 1)'
      : 'none';
    track.style.transform = `translateX(-${index * 100}%)`;
  };

  const goToSlide = (newIndex, withAnimation = true) => {
    index = newIndex;
    setTrackPosition(withAnimation);
    updateDots();
  };

  const startAutoplay = () => {
    intervalId = window.setInterval(() => {
      goToSlide(index + 1);
    }, 3000);
  };

  const stopAutoplay = () => {
    if (intervalId) {
      window.clearInterval(intervalId);
      intervalId = null;
    }
  };

  const restartAutoplay = () => {
    stopAutoplay();
    startAutoplay();
  };

  track.addEventListener('transitionend', () => {
    if (index === pageCount + 1) {
      index = 1;
      setTrackPosition(false);
    }

    if (index === 0) {
      index = pageCount;
      setTrackPosition(false);
    }

    updateDots();
  });

  carousel.addEventListener('mouseenter', stopAutoplay);
  carousel.addEventListener('mouseleave', startAutoplay);
  carousel.addEventListener('focusin', stopAutoplay);
  carousel.addEventListener('focusout', startAutoplay);

  setTrackPosition(false);
  updateDots();
  startAutoplay();
};

const setupHeroRandomLink = () => {
  const randomLink = document.querySelector('[data-random-local-link]');
  if (!randomLink) {
    return;
  }

  const extension = document.documentElement.hasAttribute('data-static-site') ? '.html' : '.php';
  const localPages = ['about', 'menu', 'experience', 'reserve'].map((page) => page + extension);
  const randomPage = localPages[Math.floor(Math.random() * localPages.length)];

  const labels = {
    en: 'Discover a random page',
    ro: 'Descopera o pagina aleatoare'
  };

  const updateLinkLabel = () => {
    const activeLanguage = document.documentElement.lang === 'ro' ? 'ro' : 'en';
    randomLink.textContent = labels[activeLanguage];
  };

  randomLink.href = randomPage;
  updateLinkLabel();
  document.addEventListener('languagechange', updateLinkLabel);
};

document.addEventListener('DOMContentLoaded', () => {
  setupAtmosphereVideoAutoplay();
  setupGalleryCarousel();
  setupHeroRandomLink();
});
