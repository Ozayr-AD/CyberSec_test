<?php
if (!defined('SITE')) { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/i18n.php';
$pageTitle = site_locale() === 'hu' ? 'Hírek' : 'News';
$activePage = 'news';
$pageHeading = 'News';
$pageIntro = 'Updates, publications, and events from the ELTE Cybersecurity Lab.';
if (site_locale() === 'hu') { $pageHeading = 'Hírek'; $pageIntro = 'Hírek, publikációk és események az ELTE Kiberbiztonsági Laboratóriumából.'; }
if (site_locale() === 'hu') { $pageIntro = 'Hírek, publikációk és események az ELTE Kiberbiztonsági Laboratóriumából.'; }
require_once __DIR__ . '/../includes/news-data.php';
$newsCategories = array_values(array_unique(array_map(static fn(array $item): string => (string)($item['category'] ?? 'Other'), $newsItems)));
$newsCategorySlug = static fn(string $category): string => strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $category), '-'));
$featuredNews = $newsItems[0] ?? null;
$newsByYear = [];
foreach (array_slice($newsItems, $featuredNews === null ? 0 : 1) as $newsItem) {
  $year = substr((string)($newsItem['date_value'] ?? ''), 0, 4);
  if ($year !== '') $newsByYear[$year][] = $newsItem;
}
include_once __DIR__ . '/../header.php';
?>
<main class="page-content news-page" id="main-content">
  <section class="news-intro" aria-labelledby="news-page-title">
    <div class="container news-container">
      <nav class="news-breadcrumb" aria-label="Breadcrumb"><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page">News</span></nav>
      <h1 id="news-page-title">News</h1>
      <p>Updates, publications, and events from the ELTE Cybersecurity Lab.</p>
    </div>
  </section>
  <div class="container">
    <nav class="news-filters" aria-label="Filter news by category" data-news-filters>
      <button class="news-filter is-active" type="button" data-news-filter="all" aria-pressed="true">All</button>
      <?php foreach ($newsCategories as $category): ?><button class="news-filter" type="button" data-news-filter="<?= htmlspecialchars($newsCategorySlug($category), ENT_QUOTES, 'UTF-8') ?>" aria-pressed="false"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></button><?php endforeach; ?>
    </nav>
    <?php if ($featuredNews !== null): ?>
      <section class="news-featured" id="news-<?= htmlspecialchars($featuredNews['id'], ENT_QUOTES, 'UTF-8') ?>" aria-labelledby="news-featured-title" data-news-entry data-category="<?= htmlspecialchars($newsCategorySlug((string)$featuredNews['category']), ENT_QUOTES, 'UTF-8') ?>">
        <div class="news-featured-copy"><p class="news-meta"><span><?= htmlspecialchars($featuredNews['category'], ENT_QUOTES, 'UTF-8') ?></span><time datetime="<?= htmlspecialchars($featuredNews['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(date('F Y', strtotime($featuredNews['date_value'] . '-01')), ENT_QUOTES, 'UTF-8') ?></time></p>
        <h2 id="news-featured-title"><a href="<?= htmlspecialchars($base . 'news.php#news-' . rawurlencode((string)$featuredNews['id']), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($featuredNews['home_title'] ?? $featuredNews['title'], ENT_QUOTES, 'UTF-8') ?></a></h2><p class="news-summary"><?= htmlspecialchars($featuredNews['summary'] ?? $featuredNews['title'], ENT_QUOTES, 'UTF-8') ?></p><a class="news-read-link" href="<?= htmlspecialchars($base . 'news.php#news-' . rawurlencode((string)$featuredNews['id']), ENT_QUOTES, 'UTF-8') ?>">Read the update <span aria-hidden="true">→</span></a></div>
        <svg class="news-featured-art" viewBox="0 0 240 180" aria-hidden="true" focusable="false"><path d="M36 122 88 52l65 42 50-48M36 122l84 24 33-52M88 52l32 94 83-100"/><circle cx="36" cy="122" r="7"/><circle cx="88" cy="52" r="7"/><circle cx="153" cy="94" r="7"/><circle cx="203" cy="44" r="7"/><circle cx="120" cy="146" r="7"/></svg>
      </section>
    <?php endif; ?>
    <div class="news-archive" aria-label="News archive" data-news-archive>
      <?php foreach ($newsByYear as $year => $yearItems): ?>
        <section class="news-year-group" aria-labelledby="news-year-<?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?>"><h2 class="news-year-heading" id="news-year-<?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?></h2><div class="news-year-grid">
          <?php foreach ($yearItems as $item): ?>
            <article class="news-archive-item" id="news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>" data-news-entry data-category="<?= htmlspecialchars($newsCategorySlug((string)$item['category']), ENT_QUOTES, 'UTF-8') ?>">
              <time class="news-archive-month" datetime="<?= htmlspecialchars($item['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(date('F', strtotime($item['date_value'] . '-01')), ENT_QUOTES, 'UTF-8') ?></time>
              <h3><a href="<?= htmlspecialchars($base . 'news.php#news-' . rawurlencode((string)$item['id']), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></a></h3>
            </article>
          <?php endforeach; ?>
        </div></section>
      <?php endforeach; ?>
    </div>
    <p class="news-empty-state" data-news-empty hidden>No announcements in this category yet.</p>
        <?php /*
        <article class="news-archive-item" id="news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="news-archive-meta">
            <div class="news-archive-meta-line">
              <span class="card-label"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
              <span aria-hidden="true">·</span>
              <time datetime="<?= htmlspecialchars($item['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time>
            </div>
          </div>
          <div class="news-archive-content">
            <h2><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <?php if (!empty($item['image'])): ?>
              <figure class="news-archive-figure">
                <img
                  src="<?= htmlspecialchars($base . 'assets/images/' . ltrim($item['image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars($item['image_alt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                  loading="lazy"
                  decoding="async"
                >
                <?php if (!empty($item['image_caption'])): ?>
                  <figcaption><?= htmlspecialchars($item['image_caption'], ENT_QUOTES, 'UTF-8') ?></figcaption>
                <?php endif; ?>
              </figure>
            <?php endif; ?>
          </div>
        </article>
        */ ?>
    </div>
  </div>
</main>
<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/js/news-page.js" defer></script>
<?php include __DIR__ . '/../footer.php'; ?>
