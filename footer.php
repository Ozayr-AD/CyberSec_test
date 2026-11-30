<?php
if (!defined('SITE')) { http_response_code(404); exit; }
if (!defined('SITE')) { http_response_code(404); exit; }
if (!defined('SITE')) { http_response_code(404); exit; }
/** Shared ELTE navy footer. */
require_once __DIR__ . '/includes/news-data.php';
?>
<footer class="site-footer">
  <div class="container foot-grid">
    <div class="foot-id">
      <?php $logoIdPrefix = 'footer-logo'; include __DIR__ . '/assets/logo.php'; unset($logoIdPrefix); ?>
      <p><b>Eötvös Loránd University</b><br>
      Department of Computer Algebra<br>
      Cybersecurity Lab<br><br>
      H-1117 Budapest, Pázmány Péter sétány 1/C</p>
    </div>
    <div>
      <h5>University</h5>
      <ul>
        <li><a href="https://www.elte.hu/en">ELTE</a></li>
        <li><a href="https://www.inf.elte.hu/en">Faculty of Informatics</a></li>
        <li><a href="https://compalg.inf.elte.hu/en">Department of Computer Algebra</a></li>
      </ul>
    </div>
    <div>
      <h5>Lab</h5>
      <ul>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>research.php">Research</a></li>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>projects.php">Projects</a></li>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>publications.php">Publications</a></li>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>team.php">Our Team</a></li>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>contact.php">Contact</a></li>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>registration.php"><?= site_text('Registration', 'Jelentkezés') ?></a></li>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>privacy.php"><?= site_text('Privacy', 'Adatvédelem') ?></a></li>
        <li><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>cookies.php"><?= site_text('Cookies', 'Sütik') ?></a></li>
      </ul>
    </div>
  </div>
  <div class="container foot-base">
    <span>© <?php echo date('Y'); ?> Eötvös Loránd University — All rights reserved</span>
    <span><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>contact.php">Contact</a> · <a href="https://github.com/elte-cybersec" target="_blank" rel="noopener noreferrer">GitHub</a></span>
  </div>
</footer>
<aside class="news-widget" data-news-widget aria-label="Lab news">
  <section class="news-widget-panel" id="news-widget-panel" aria-labelledby="news-widget-title" hidden>
    <header class="news-widget-header">
      <div>
        <p class="news-widget-eyebrow">ELTE Cybersecurity Lab</p>
        <h2 id="news-widget-title">Latest From Us</h2>
      </div>
      <button class="news-widget-close" type="button" aria-label="Close news panel">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
      </button>
    </header>
    <div class="news-widget-content">
      <?php foreach (array_slice($newsItems, 0, 4) as $item): ?>
        <a class="news-widget-item" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>news.php#news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
          <span class="news-widget-item-meta">
            <span class="news-widget-category"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
            <time><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time>
          </span>
          <span class="news-widget-item-title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></span>
          <span class="news-widget-arrow" aria-hidden="true">↗</span>
        </a>
      <?php endforeach; ?>
      <a class="news-widget-all" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>news.php">Browse all news <span aria-hidden="true">→</span></a>
    </div>
  </section>
  <button class="news-widget-toggle" type="button" aria-label="Open latest news" aria-expanded="false" aria-controls="news-widget-panel">
    <svg class="news-widget-icon" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M5 4.75h14a1.75 1.75 0 0 1 1.75 1.75v9.25A1.75 1.75 0 0 1 19 17.5h-8l-4.25 3v-3H5a1.75 1.75 0 0 1-1.75-1.75V6.5A1.75 1.75 0 0 1 5 4.75Z" />
      <path d="M7.5 9h9M7.5 12.5h6" />
    </svg>
    <span class="news-widget-toggle-label">Latest news</span>
  </button>
</aside>
<?php if (($activePage ?? '') === 'home'): ?>
  <script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/js/hero-network.js?v=<?= rawurlencode((string) (@filemtime(__DIR__ . '/assets/js/hero-network.js') ?: 1)) ?>" defer></script>
<?php endif; ?>

<?php foreach (['site-nav.js', 'news-widget.js', 'privacy.js'] as $footerScript): ?>
<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/js/<?= rawurlencode($footerScript) ?>?v=<?= rawurlencode((string) (@filemtime(__DIR__ . '/assets/js/' . $footerScript) ?: 1)) ?>" defer></script>
<?php endforeach; ?>


</body>
</html>
