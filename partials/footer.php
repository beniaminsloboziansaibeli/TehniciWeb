<?php
if (!isset($footerAddress)) {
    $footerAddress = 'Address: 123 Luxury Avenue, City, Country';
}

if (!isset($pageScripts)) {
    $pageScripts = [];
}
?>
  </main>

  <footer class="site-footer">
    <div class="site-footer__inner">
      <div class="site-footer__brand-block">
        <h2 class="site-footer__brand">Noir &amp; Gold Cafe</h2>
        <p class="site-footer__address"><?= htmlspecialchars($footerAddress, ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <div class="site-footer__hours-block">
        <h3 class="site-footer__heading">Hours</h3>
        <p class="site-footer__text">Mon - Fri: 07:00 - 22:00</p>
        <p class="site-footer__text">Sat - Sun: 08:00 - 23:00</p>
      </div>
      <div class="site-footer__social-block">
        <h3 class="site-footer__heading">Social</h3>
        <ul class="site-footer__social-list">
          <li class="site-footer__social-item"><a class="site-footer__social-link" href="#" aria-label="Instagram placeholder">Instagram</a></li>
          <li class="site-footer__social-item"><a class="site-footer__social-link" href="#" aria-label="Facebook placeholder">Facebook</a></li>
        </ul>
      </div>
    </div>
    <p class="site-footer__copyright">&copy; 2026 Noir &amp; Gold Cafe. All rights reserved.</p>
  </footer>

  <script src="js/language-switcher.js" defer></script>
<?php foreach ($pageScripts as $script): ?>
  <script src="<?= htmlspecialchars($script['src'], ENT_QUOTES, 'UTF-8') ?>"<?= !empty($script['defer']) ? ' defer' : '' ?>></script>
<?php endforeach; ?>
</body>
</html>
