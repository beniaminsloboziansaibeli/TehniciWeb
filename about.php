<?php
$pageTitle = 'About | Noir & Gold Cafe';
$pageDescription = 'About Noir & Gold Cafe - our story, values, and origin.';
$currentPage = 'about';
include __DIR__ . '/partials/header.php';
?>
    <section class="page-hero page-hero--about" aria-labelledby="about-hero-title">
      <div class="container page-hero__content">
        <h1 class="page-hero__title" id="about-hero-title">Our Story in Noir &amp; Gold</h1>
        <p class="page-hero__subtitle">A modern-luxury café rooted in craft, hospitality, and timeless atmosphere.</p>
      </div>
    </section>

    <section class="about-story" aria-labelledby="about-story-title">
      <div class="about-story__inner container">
        <div class="about-story__content">
          <h2 class="about-story__title" id="about-story-title">Story</h2>
          <p class="about-story__text">Noir &amp; Gold Café began with a simple vision: pair exceptional coffee with refined design and warm service. Every cup is prepared with precision, every detail chosen to create an experience that feels both intimate and elevated.</p>
        </div>
        <div class="about-story__image" role="img" aria-label="Story placeholder image">
          <img class="about-story__media" src="images/staff.webp" alt="Our team behind the bar" fetchpriority="high">
        </div>
      </div>
    </section>

    <section class="about-values" aria-labelledby="about-values-title">
      <div class="about-values__inner container">
        <h2 class="about-values__title" id="about-values-title">Values</h2>
        <div class="about-values__grid">
          <article class="about-values__card">
            <div class="about-values__card-media">
              <img class="about-values__card-image" src="images/Value/value1.webp" alt="Noir Espresso" loading="lazy">
            </div>
            <h3 class="about-values__card-title">Craft First</h3>
            <p class="about-values__card-text">Intentional brewing and culinary precision in every service.</p>
          </article>
          <article class="about-values__card">
            <div class="about-values__card-media">
              <img class="about-values__card-image" src="images/Value/value2.webp" alt="Velvet Mocha" loading="lazy">
            </div>
            <h3 class="about-values__card-title">Guest-Centered</h3>
            <p class="about-values__card-text">Personal hospitality designed around comfort and elegance.</p>
          </article>
          <article class="about-values__card">
            <div class="about-values__card-media">
              <img class="about-values__card-image" src="images/Value/value3.webp" alt="Noir Honey Flat White" loading="lazy">
            </div>
            <h3 class="about-values__card-title">Quality Sourcing</h3>
            <p class="about-values__card-text">Thoughtfully selected beans and ingredients from trusted partners.</p>
          </article>
          <article class="about-values__card">
            <div class="about-values__card-media">
              <img class="about-values__card-image" src="images/Value/value4.webp" alt="Nitro Noir" loading="lazy">
            </div>
            <h3 class="about-values__card-title">Atmosphere</h3>
            <p class="about-values__card-text">A distinct setting where mornings glow and evenings linger.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="about-origin" aria-labelledby="about-origin-title">
      <div class="about-origin__inner container">
        <div class="about-origin__image" role="img" aria-label="Origin placeholder image">
          <img class="about-origin__media" src="images/menu/smoked-salmon-croissant.webp" alt="Smoked Salmon Croissant" loading="lazy">
        </div>
        <div class="about-origin__content">
          <h2 class="about-origin__title" id="about-origin-title">Origin</h2>
          <p class="about-origin__text">Our coffee program celebrates single-origin character and seasonal profiles. From origin to cup, we focus on transparency, freshness, and a flavor experience that feels both bold and balanced.</p>
        </div>
      </div>
    </section>

    <section class="about-quote" aria-label="Brand quote">
      <div class="about-quote__inner container">
        <blockquote class="about-quote__text">“Luxury is not excess — it is intention in every detail.”</blockquote>
      </div>
    </section>

    <section class="about-cta" aria-labelledby="about-cta-title">
      <div class="about-cta__inner container">
        <h2 class="about-cta__title" id="about-cta-title">Discover the Menu</h2>
        <p class="about-cta__subtitle">Explore signature coffee, elegant desserts, and seasonal favorites.</p>
        <a class="btn btn--primary" href="menu.php">Explore Menu</a>
      </div>
    </section>
<?php include __DIR__ . '/partials/footer.php'; ?>
