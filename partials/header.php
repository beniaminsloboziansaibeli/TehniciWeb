<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Noir & Gold Cafe';
}

if (!isset($pageDescription)) {
    $pageDescription = 'Noir & Gold Cafe';
}

if (!isset($currentPage)) {
    $currentPage = '';
}

if (!isset($extraHeadMarkup)) {
    $extraHeadMarkup = '';
}

if (!function_exists('isActivePage')) {
    function isActivePage(string $page, string $currentPage): bool
    {
        return $page === $currentPage;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="css/style.css">
  <?= $extraHeadMarkup ?>
</head>
<body class="site">
  <header class="site-header">
    <nav class="site-nav site-nav--sticky" aria-label="Primary">
      <div class="site-nav__inner">
        <a class="site-nav__logo" href="index.php" aria-label="Noir &amp; Gold Cafe Home">Noir &amp; Gold Cafe</a>
        <ul class="site-nav__links">
          <li class="site-nav__item"><a class="site-nav__link<?= isActivePage('index', $currentPage) ? ' site-nav__link--active' : '' ?>" href="index.php"<?= isActivePage('index', $currentPage) ? ' aria-current="page"' : '' ?>>Home</a></li>
          <li class="site-nav__item"><a class="site-nav__link<?= isActivePage('about', $currentPage) ? ' site-nav__link--active' : '' ?>" href="about.php"<?= isActivePage('about', $currentPage) ? ' aria-current="page"' : '' ?>>About</a></li>
          <li class="site-nav__item"><a class="site-nav__link<?= isActivePage('menu', $currentPage) ? ' site-nav__link--active' : '' ?>" href="menu.php"<?= isActivePage('menu', $currentPage) ? ' aria-current="page"' : '' ?>>Menu</a></li>
          <li class="site-nav__item"><a class="site-nav__link<?= isActivePage('experience', $currentPage) ? ' site-nav__link--active' : '' ?>" href="experience.php"<?= isActivePage('experience', $currentPage) ? ' aria-current="page"' : '' ?>>Experience</a></li>
          <li class="site-nav__item"><a class="site-nav__link<?= isActivePage('reserve', $currentPage) ? ' site-nav__link--active' : '' ?>" href="reserve.php"<?= isActivePage('reserve', $currentPage) ? ' aria-current="page"' : '' ?>>Contact</a></li>
        </ul>
        <a class="site-nav__reserve-btn" href="reserve.php">Reserve</a>
        <button class="site-nav__lang-btn" type="button" data-language-toggle aria-label="Switch language">RO</button>
      </div>
    </nav>
  </header>

  <main class="site-main">
