<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
/** Shared ELTE navy footer, floating news widget, and site-wide scripts. */
$footerNews = array_slice(news_all(), 0, 4);
?>
<footer class="site-footer">
  <div class="container foot-grid">
    <div class="foot-id">
      <img src="<?= e(versioned_asset_url('assets/images/logos/elte-ik-cybersecurity-lab.svg')) ?>" alt="" width="180" height="31" loading="lazy" decoding="async">
      <p><b><?= t('Eötvös Loránd University', 'Eötvös Loránd Tudományegyetem') ?></b><br>
      <?= t('Faculty of Informatics', 'Informatikai Kar') ?><br>
      <?= t('Department of Computer Algebra', 'Komputeralgebra Tanszék') ?><br>
      <?= t('Cybersecurity Lab', 'Kiberbiztonsági Laboratórium') ?><br><br>
      <?= t('H-1117 Budapest, Pázmány Péter sétány 1/C, Hungary', '1117 Budapest, Pázmány Péter sétány 1/C') ?></p>
    </div>
    <div>
      <h2 class="foot-heading"><?= t('University', 'Egyetem') ?></h2>
      <ul>
        <li><a href="<?= e(site_text('https://www.elte.hu/en', 'https://www.elte.hu/')) ?>">ELTE</a></li>
        <li><a href="<?= e(site_text('https://www.inf.elte.hu/en', 'https://www.inf.elte.hu/')) ?>"><?= t('Faculty of Informatics', 'Informatikai Kar') ?></a></li>
        <li><a href="<?= e(site_text('https://compalg.inf.elte.hu/en', 'https://compalg.inf.elte.hu/')) ?>"><?= t('Department of Computer Algebra', 'Komputeralgebra Tanszék') ?></a></li>
      </ul>
    </div>
    <div>
      <h2 class="foot-heading"><?= t('Lab', 'Labor') ?></h2>
      <ul>
        <li><a href="<?= e(page_url('research.php')) ?>"><?= t('Research', 'Kutatás') ?></a></li>
        <li><a href="<?= e(page_url('projects.php')) ?>"><?= t('Projects', 'Projektek') ?></a></li>
        <li><a href="<?= e(page_url('publications.php')) ?>"><?= t('Publications', 'Publikációk') ?></a></li>
        <li><a href="<?= e(page_url('team.php')) ?>"><?= t('Our Team', 'Csapatunk') ?></a></li>
        <li><a href="<?= e(page_url('registration.php')) ?>"><?= t('Registration', 'Jelentkezés') ?></a></li>
        <li><a href="<?= e(page_url('contact.php')) ?>"><?= t('Contact', 'Kapcsolat') ?></a></li>
      </ul>
    </div>
    <div>
      <h2 class="foot-heading"><?= t('Privacy', 'Adatvédelem') ?></h2>
      <ul>
        <li><a href="<?= e(page_url('privacy.php')) ?>"><?= t('Privacy notice', 'Adatvédelmi tájékoztató') ?></a></li>
        <li><a href="<?= e(page_url('cookies.php')) ?>"><?= t('Cookie policy', 'Süti tájékoztató') ?></a></li>
        <li><a href="<?= e(page_url('cookies.php')) ?>" data-cookie-settings><?= t('Cookie settings', 'Sütibeállítások') ?></a></li>
      </ul>
    </div>
  </div>
  <div class="container foot-base">
    <span>© <?= date('Y') ?> <?= t('Eötvös Loránd University — All rights reserved', 'Eötvös Loránd Tudományegyetem — Minden jog fenntartva') ?></span>
    <span><a href="https://github.com/elte-cybersec" target="_blank" rel="noopener noreferrer">GitHub <span aria-hidden="true">↗</span></a></span>
  </div>
</footer>
<aside class="news-widget" data-news-widget aria-label="<?= t('Lab news', 'A labor hírei') ?>">
  <section class="news-widget-panel" id="news-widget-panel" aria-labelledby="news-widget-title" hidden>
    <header class="news-widget-header">
      <div>
        <p class="news-widget-eyebrow"><?= t('ELTE Cybersecurity Lab', 'ELTE Kiberbiztonsági Laboratórium') ?></p>
        <h2 id="news-widget-title"><?= t('Latest news', 'Legfrissebb hírek') ?></h2>
      </div>
      <button class="news-widget-close" type="button" aria-label="<?= t('Close news panel', 'Hírpanel bezárása') ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
      </button>
    </header>
    <div class="news-widget-content">
      <?php foreach ($footerNews as $item): ?>
        <a class="news-widget-item" href="<?= e(news_url($item)) ?>">
          <span class="news-widget-item-meta">
            <span class="news-widget-category"><?= e(news_category_label((string) $item['category'])) ?></span>
            <time datetime="<?= e((string) $item['date']) ?>"><?= e(format_month((string) $item['date'])) ?></time>
          </span>
          <span class="news-widget-item-title"><?= e(tr($item['title'])) ?></span>
          <span class="news-widget-arrow" aria-hidden="true">→</span>
        </a>
      <?php endforeach; ?>
      <a class="news-widget-all" href="<?= e(page_url('news.php')) ?>"><?= t('All news', 'Összes hír') ?> <span aria-hidden="true">→</span></a>
    </div>
  </section>
  <button class="news-widget-toggle" type="button" aria-label="<?= t('Open latest news', 'Legfrissebb hírek megnyitása') ?>" aria-expanded="false" aria-controls="news-widget-panel" data-label-open="<?= t('Open latest news', 'Legfrissebb hírek megnyitása') ?>" data-label-close="<?= t('Close latest news', 'Legfrissebb hírek bezárása') ?>">
    <svg class="news-widget-icon" viewBox="0 0 24 24" aria-hidden="true">
      <path d="M5 4.75h14a1.75 1.75 0 0 1 1.75 1.75v9.25A1.75 1.75 0 0 1 19 17.5h-8l-4.25 3v-3H5a1.75 1.75 0 0 1-1.75-1.75V6.5A1.75 1.75 0 0 1 5 4.75Z" />
      <path d="M7.5 9h9M7.5 12.5h6" />
    </svg>
    <span class="news-widget-toggle-label"><?= t('Latest news', 'Legfrissebb hírek') ?></span>
  </button>
</aside>
<?php foreach (['site-nav.js', 'news-widget.js', 'privacy.js'] as $footerScript): ?>
<script src="<?= e(versioned_asset_url('assets/js/' . $footerScript)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
