<?php
require_once __DIR__ . '/helpers/products-handler.php';

$productsByCategory = get_active_products_grouped();
$categoryHeadingId = function($category) {
  $slug = strtolower((string)$category);
  $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
  $slug = trim((string)$slug, '-');

  return ($slug !== '' ? $slug : 'category') . '-title';
};

$productDetailsId = function($productId) {
  $slug = strtolower((string)$productId);
  $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
  $slug = trim((string)$slug, '-');

  return 'desc-' . ($slug !== '' ? $slug : 'product');
};

$pageTitle = 'Menu | Noir & Gold Cafe';
$pageDescription = 'Menu at Noir & Gold Cafe - espresso, signature coffee, desserts, and brunch.';
$currentPage = 'menu';
include __DIR__ . '/partials/header.php';
?>
    <section class="page-hero page-hero--menu" aria-labelledby="menu-hero-title">
      <div class="container page-hero__content">
        <h1 class="page-hero__title" id="menu-hero-title">Curated Menu</h1>
        <p class="page-hero__subtitle">From refined espresso rituals to indulgent desserts and elegant brunch plates.</p>
      </div>
    </section>

    <section class="menu-header" aria-labelledby="menu-header-title">
      <div class="menu-header__inner container">
        <div class="menu-header__content">
          <h2 class="menu-header__title" id="menu-header-title">Crafted for Every Moment</h2>
          <p class="menu-header__text">Our offerings are balanced between classic precision and modern flavor expression.</p>
        </div>
        <article class="menu-featured">
          <div class="menu-featured__image">
            <img class="media-image" src="images/menu/golden-latte.webp" alt="Golden Latte" fetchpriority="high">
          </div>
          <h3 class="menu-featured__title">Featured: Golden Latte</h3>
          <p class="menu-featured__desc">Turmeric-honey infusion with silky milk and warm spice notes.</p>
          <p class="menu-featured__price">$6.00</p>
        </article>
      </div>
    </section>

    <?php if (empty($productsByCategory)): ?>
      <section class="menu-category" aria-labelledby="menu-empty-title">
        <div class="menu-category__inner container">
          <h2 class="menu-category__title" id="menu-empty-title">Menu in Progress</h2>
          <ul class="menu-list">
            <li class="menu-list__item">
              <article class="menu-product">
                <div class="menu-product__content">
                  <div class="menu-list__head">
                    <h3 class="menu-list__name">No active products available</h3>
                  </div>
                  <div class="menu-product__details" style="display:block;">
                    <p class="menu-list__desc">The menu is being updated. Please check back shortly.</p>
                  </div>
                </div>
              </article>
            </li>
          </ul>
        </div>
      </section>
    <?php else: ?>
      <?php foreach ($productsByCategory as $category => $products): ?>
        <?php $headingId = $categoryHeadingId($category); ?>
        <section class="menu-category" aria-labelledby="<?php echo htmlspecialchars($headingId); ?>">
          <div class="menu-category__inner container">
            <h2 class="menu-category__title" id="<?php echo htmlspecialchars($headingId); ?>"><?php echo htmlspecialchars((string)$category); ?></h2>
            <ul class="menu-list">
              <?php foreach ($products as $product): ?>
                <?php $detailsId = $productDetailsId((string)($product['id'] ?? '')); ?>
                <li class="menu-list__item">
                  <article class="menu-product">
                    <div class="menu-product__media">
                      <?php if (!empty($product['image'])): ?>
                        <img class="media-image" src="<?php echo htmlspecialchars((string)$product['image']); ?>" alt="<?php echo htmlspecialchars((string)($product['name'] ?? 'Menu item')); ?>" loading="lazy">
                      <?php endif; ?>
                    </div>
                    <div class="menu-product__content">
                      <div class="menu-list__head">
                        <h3 class="menu-list__name"><?php echo htmlspecialchars((string)($product['name'] ?? '')); ?></h3>
                        <span class="menu-list__price">$<?php echo htmlspecialchars(number_format((float)($product['price'] ?? 0), 2)); ?></span>
                      </div>
                      <button class="menu-product__toggle" type="button" aria-expanded="false" aria-controls="<?php echo htmlspecialchars($detailsId); ?>">
                        <span class="menu-product__toggle-icon" aria-hidden="true">+</span>
                        <span class="menu-product__toggle-text">Descriere</span>
                      </button>
                      <div class="menu-product__details" id="<?php echo htmlspecialchars($detailsId); ?>" hidden>
                        <p class="menu-list__desc"><?php echo htmlspecialchars((string)($product['description'] ?? 'No description available.')); ?></p>
                      </div>
                    </div>
                  </article>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </section>
      <?php endforeach; ?>
    <?php endif; ?>
<?php
$pageScripts = [
    ['src' => 'js/menu-interactions.js', 'defer' => true],
];
include __DIR__ . '/partials/footer.php';
?>
