<?php
$pageTitle = 'Noir & Gold Cafe | Modern-Luxury Cafe';
$pageDescription = 'Noir & Gold Cafe - Modern luxury coffee, artisan desserts, and evening lounge atmosphere.';
$currentPage = 'index';
$extraHeadMarkup = '<link rel="preload" as="image" href="images/interior.webp" fetchpriority="high">';
include __DIR__ . '/partials/header.php';
?>
    <section class="hero hero--bg" aria-labelledby="hero-title">
      <div class="hero__overlay"></div>
      <div class="hero__content">
        <p class="hero__eyebrow">Modern Luxury Café</p>
        <h1 class="hero__title" id="hero-title">Noir Nights, Golden Mornings</h1>
        <p class="hero__subtitle">Elevated coffee rituals, artisan creations, and an atmosphere designed for unforgettable moments.</p>
        <div class="hero__actions">
          <a class="btn btn--primary" href="menu.php">Explore Menu</a>
          <a class="btn btn--secondary" href="reserve.php">Reserve a Table</a>
        </div>
        <a class="hero__random-link" data-random-local-link href="about.php">Discover a random page</a>
      </div>
    </section>

    <section class="highlights" aria-labelledby="highlights-title">
      <div class="highlights__inner">
        <h2 class="highlights__title" id="highlights-title">Signature Highlights</h2>
        <div class="highlights__grid">
          <article class="product-card">
            <div class="product-card__image product-card__image--espresso">
              <img class="media-image" src="images/espresso.webp" alt="Noir Espresso" loading="lazy">
            </div>
            <h3 class="product-card__name">Noir Espresso</h3>
            <p class="product-card__desc">Intense single-origin shot with dark cocoa finish.</p>
            <p class="product-card__price">$4.50</p>
          </article>

          <article class="product-card">
            <div class="product-card__image product-card__image--latte">
              <img class="media-image" src="images/golden-latte.webp" alt="Golden Latte" loading="lazy">
            </div>
            <h3 class="product-card__name">Golden Latte</h3>
            <p class="product-card__desc">Velvety turmeric-honey latte with warm spice notes.</p>
            <p class="product-card__price">$6.00</p>
          </article>

          <article class="product-card">
            <div class="product-card__image product-card__image--mocha">
              <img class="media-image" src="images/velvet-mocha.webp" alt="Velvet Mocha" loading="lazy">
            </div>
            <h3 class="product-card__name">Velvet Mocha</h3>
            <p class="product-card__desc">Silky chocolate mocha finished with soft cream.</p>
            <p class="product-card__price">$6.50</p>
          </article>
        </div>
      </div>
    </section>

    <section class="atmosphere" aria-labelledby="atmosphere-title">
      <div class="atmosphere__inner">
        <div class="atmosphere__content">
          <h2 class="atmosphere__title" id="atmosphere-title">The Atmosphere</h2>
          <p class="atmosphere__text">From polished brass details to ambient evening lighting, Noir &amp; Gold Café blends refined design with intimate comfort for every visit.</p>
        </div>
        <div class="atmosphere__image atmosphere__image--video">
          <video class="atmosphere__video is-active" autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="images/atmosphere-poster.webp">
            <source src="images/atmosphere-loop.mp4" type="video/mp4">
          </video>
        </div>
      </div>
    </section>

    <section class="promise" aria-labelledby="promise-title">
      <div class="promise__inner">
        <h2 class="promise__title" id="promise-title">Craft Promise</h2>
        <div class="promise__grid">
          <article class="promise-card">
            <div class="promise-card__icon">
              <img class="promise-card__icon-image" src="images/single-origin_beans.webp" alt="Single-origin beans icon" loading="lazy">
            </div>
            <h3 class="promise-card__heading">Single-origin beans</h3>
          </article>
          <article class="promise-card">
            <div class="promise-card__icon">
              <img class="promise-card__icon-image" src="images/artisan_desserts.webp" alt="Artisan desserts icon" loading="lazy">
            </div>
            <h3 class="promise-card__heading">Artisan desserts</h3>
          </article>
          <article class="promise-card">
            <div class="promise-card__icon">
              <img class="promise-card__icon-image" src="images/evening_lounge_vibe.webp" alt="Evening lounge vibe icon" loading="lazy">
            </div>
            <h3 class="promise-card__heading">Evening lounge vibe</h3>
          </article>
        </div>
      </div>
    </section>

    <section class="gallery" aria-labelledby="gallery-title">
      <div class="gallery__inner">
        <h2 class="gallery__title" id="gallery-title">Mini Gallery</h2>
        <div class="gallery__carousel" data-gallery-carousel>
          <div class="gallery__viewport">
            <div class="gallery__track">
              <div class="gallery__page">
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/interior_1.webp" alt="Gallery image 1" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/interior_2.webp" alt="Gallery image 2" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/interior_3.webp" alt="Gallery image 3" loading="lazy">
                </figure>
              </div>
              <div class="gallery__page">
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/interior_4.webp" alt="Gallery image 4" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/table_1.webp" alt="Gallery image 5" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/table_2.webp" alt="Gallery image 6" loading="lazy">
                </figure>
              </div>
              <div class="gallery__page">
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/terrace_1.webp" alt="Gallery image 7" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/terrace_2.webp" alt="Gallery image 8" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/terrace_3.webp" alt="Gallery image 9" loading="lazy">
                </figure>
              </div>
              <div class="gallery__page">
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/terrace_morning_1.webp" alt="Gallery image 10" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/terrace_morning_2.webp" alt="Gallery image 11" loading="lazy">
                </figure>
                <figure class="gallery__slide">
                  <img class="media-image" src="images/gallery/interior_1.webp" alt="Gallery image 12" loading="lazy">
                </figure>
              </div>
            </div>
          </div>
          <div class="gallery__nav" aria-label="Gallery navigation"></div>
        </div>
      </div>
    </section>
<?php
$pageScripts = [
    ['src' => 'js/home-interactions.js', 'defer' => false],
];
include __DIR__ . '/partials/footer.php';
?>
