<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('News', 'Hírek');
$activePage = 'news';
$newsItems = news_all();
$featuredNews = $newsItems[0] ?? null;

// Category filters with counts, in the order defined in news_categories().
$categoryCounts = array_count_values(array_map(static fn(array $item): string => (string) $item['category'], $newsItems));
$newsFilters = array_intersect_key(news_categories(), $categoryCounts);

// The rest of the archive, grouped by year. Years older than last year start collapsed.
$newsByYear = [];
foreach (array_slice($newsItems, $featuredNews === null ? 0 : 1) as $item) {
  $newsByYear[substr((string) $item['date'], 0, 4)][] = $item;
}
$openFromYear = $featuredNews !== null ? (int) substr((string) $featuredNews['date'], 0, 4) - 1 : 0;
$publicationLink = static function (array $item): ?array {
  $id = (string) ($item['related']['publication'] ?? '');
  return $id === '' ? null : publication_find($id);
};
$newsYears = array_values(array_unique(array_map(static fn(array $item): string => substr((string) $item['date'], 0, 4), $newsItems)));

$pageIntro = site_text('Updates, publications, and events from the ELTE Cybersecurity Lab.', 'Hírek, publikációk és események az ELTE Kiberbiztonsági Laboratóriumból.');

include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content news-page">
  <div class="container">
    <div class="news-controls" data-news-controls hidden>
      <label class="news-search-label" for="news-search"><?= t('Search news', 'Hírek keresése') ?></label>
      <input class="news-search" id="news-search" type="search" data-news-search placeholder="<?= t('Search titles, summaries, or locations', 'Keresés címekben, összefoglalókban vagy helyszínekben') ?>">
      <label class="news-year-label" for="news-year-filter"><?= t('Year', 'Év') ?></label>
      <select class="news-year-filter" id="news-year-filter" data-news-year-filter>
        <option value="all"><?= t('All years', 'Minden év') ?></option>
        <?php foreach ($newsYears as $year): ?><option value="<?= e($year) ?>"><?= e($year) ?></option><?php endforeach; ?>
      </select>
      <nav class="news-filters" aria-label="<?= t('Filter news by category', 'Hírek szűrése kategória szerint') ?>" data-news-filters>
      <button class="news-filter is-active" type="button" data-news-filter="all" aria-pressed="true"><?= t('All', 'Összes') ?> <span class="news-filter-count"><?= count($newsItems) ?></span></button>
      <?php foreach ($newsFilters as $key => $label): ?>
        <button class="news-filter" type="button" data-news-filter="<?= e($key) ?>" aria-pressed="false"><?= e(tr($label)) ?> <span class="news-filter-count"><?= (int) $categoryCounts[$key] ?></span></button>
      <?php endforeach; ?>
      </nav>
    </div>

    <?php if ($featuredNews !== null): ?>
      <article class="news-featured" id="news-<?= e((string) $featuredNews['id']) ?>" data-news-entry data-category="<?= e((string) $featuredNews['category']) ?>" data-year="<?= e(substr((string) $featuredNews['date'], 0, 4)) ?>" data-search="<?= e(tr($featuredNews['title']) . ' ' . tr($featuredNews['summary'] ?? '') . ' ' . tr($featuredNews['location'] ?? '') . ' ' . news_category_label((string) $featuredNews['category'])) ?>">
        <div class="news-featured-copy">
          <p class="news-meta">
            <span class="news-chip" data-category="<?= e((string) $featuredNews['category']) ?>"><?= e(news_category_label((string) $featuredNews['category'])) ?></span>
            <time datetime="<?= e((string) $featuredNews['date']) ?>"><?= e(format_month((string) $featuredNews['date'])) ?></time>
            <?php if (!empty($featuredNews['location'])): ?><span class="news-location"><?= e(tr($featuredNews['location'])) ?></span><?php endif; ?>
          </p>
          <h2><a href="<?= e(news_url($featuredNews)) ?>"><?= e(tr($featuredNews['title'])) ?></a></h2>
          <p class="news-summary"><?= e(tr($featuredNews['summary'] ?? '')) ?></p>
          <a class="news-read-link" href="<?= e(news_url($featuredNews)) ?>"><?= t('Read more', 'Tovább') ?> <span aria-hidden="true">→</span></a>
        </div>
        <?php if (!empty($featuredNews['image']['src'])): ?>
          <img class="news-featured-image" src="<?= e(asset_url('assets/images/' . $featuredNews['image']['src'])) ?>" alt="<?= e(tr($featuredNews['image']['alt'] ?? '')) ?>" loading="lazy" decoding="async">
        <?php else: ?>
          <svg class="news-featured-art" viewBox="0 0 240 180" aria-hidden="true" focusable="false"><path d="M36 122 88 52l65 42 50-48M36 122l84 24 33-52M88 52l32 94 83-100"/><circle cx="36" cy="122" r="7"/><circle cx="88" cy="52" r="7"/><circle cx="153" cy="94" r="7"/><circle cx="203" cy="44" r="7"/><circle cx="120" cy="146" r="7"/></svg>
        <?php endif; ?>
      </article>
    <?php endif; ?>

    <div class="news-list" data-news-archive>
      <?php foreach ($newsByYear as $year => $yearItems): ?>
        <?php
        $isOpen = (int) $year >= $openFromYear;
        $countLabel = count($yearItems) === 1 ? site_text('1 update', '1 hír') : count($yearItems) . ' ' . site_text('updates', 'hír');
        ?>
        <<?= $isOpen ? 'section' : 'details' ?> class="news-year<?= $isOpen ? '' : ' news-year-older' ?>" data-news-year aria-labelledby="news-year-<?= e((string) $year) ?>">
          <?php if ($isOpen): ?>
            <h2 class="news-year-heading" id="news-year-<?= e((string) $year) ?>"><?= e((string) $year) ?></h2>
          <?php else: ?>
            <summary class="news-year-heading" id="news-year-<?= e((string) $year) ?>"><?= e((string) $year) ?> <span class="news-year-count">· <?= e($countLabel) ?></span></summary>
          <?php endif; ?>
          <?php foreach ($yearItems as $item): ?>
            <?php $publication = $publicationLink($item); ?>
            <article class="news-row" id="news-<?= e((string) $item['id']) ?>" data-news-entry data-category="<?= e((string) $item['category']) ?>" data-year="<?= e(substr((string) $item['date'], 0, 4)) ?>" data-search="<?= e(tr($item['title']) . ' ' . tr($item['summary'] ?? '') . ' ' . tr($item['location'] ?? '') . ' ' . news_category_label((string) $item['category'])) ?>">
              <time class="news-row-date" datetime="<?= e((string) $item['date']) ?>">
                <span class="news-row-month"><?= e(format_month_name((string) $item['date'])) ?></span>
                <span class="news-row-year"><?= e(substr((string) $item['date'], 0, 4)) ?></span>
              </time>
              <div class="news-row-body">
                <p class="news-row-meta">
                  <span class="news-chip" data-category="<?= e((string) $item['category']) ?>"><?= e(news_category_label((string) $item['category'])) ?></span>
                  <?php if (!empty($item['location'])): ?><span class="news-location"><?= e(tr($item['location'])) ?></span><?php endif; ?>
                </p>
                <h3><a href="<?= e(news_url($item)) ?>"><?= e(tr($item['title'])) ?></a></h3>
                <?php if (!empty($item['summary'])): ?><p class="news-row-summary"><?= e(tr($item['summary'])) ?></p><?php endif; ?>
                <?php if ($publication !== null): ?>
                  <p class="news-row-links"><a href="<?= e((string) $publication['url']) ?>" target="_blank" rel="noopener noreferrer"><?= t('Read the paper', 'A cikk elolvasása') ?> <span aria-hidden="true">↗</span></a></p>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </<?= $isOpen ? 'section' : 'details' ?>>
      <?php endforeach; ?>
    </div>
    <p class="news-empty-state" data-news-empty hidden role="status"><?= t('No news matches your search and filters. Try changing or clearing them.', 'Nincs a keresésnek és a szűrőknek megfelelő hír. Módosítsd vagy töröld a feltételeket.') ?></p>
  </div>
</main>
<script src="<?= e(versioned_asset_url('assets/js/news-page.js')) ?>" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
