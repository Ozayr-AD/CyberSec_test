<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$requestedId = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$newsItem = news_find($requestedId);
if ($newsItem === null) {
  require __DIR__ . '/not-found.php';
  return;
}

$pageTitle = tr($newsItem['title']);
$activePage = 'news';
$metaDescription = tr($newsItem['summary'] ?? '') ?: null;
$canonicalPath = 'news-item.php?id=' . rawurlencode((string) $newsItem['id']);
$publication = !empty($newsItem['related']['publication']) ? publication_find((string) $newsItem['related']['publication']) : null;
$project = !empty($newsItem['related']['project']) ? project_find((string) $newsItem['related']['project']) : null;
$research = is_array($project['researchDirection'] ?? null) ? $project['researchDirection'] : null;
$body = $newsItem['body'][site_locale()] ?? $newsItem['body']['en'] ?? [];
$body = is_array($body) ? $body : [$body];
$moreNews = array_slice(array_values(array_filter(news_all(), static fn(array $item): bool => $item['id'] !== $newsItem['id'])), 0, 3);

// Shared intro: Home / News / <month>, then category, date, and location above the title.
$pageBreadcrumb = [[site_text('News', 'Hírek'), page_url('news.php')]];
$breadcrumbCurrent = format_month((string) $newsItem['date']);
$pageIntroMeta = '<p class="news-meta">'
  . '<span class="news-chip">' . e(news_category_label((string) $newsItem['category'])) . '</span>'
  . '<time datetime="' . e((string) $newsItem['date']) . '">' . e(format_month((string) $newsItem['date'])) . '</time>'
  . (!empty($newsItem['location']) ? '<span class="news-location">' . e(tr($newsItem['location'])) . '</span>' : '')
  . '</p>';

include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content news-page">
  <div class="container">
    <article class="news-article">
      <?php if (!empty($newsItem['summary'])): ?>
        <p class="news-article-lede"><?= e(tr($newsItem['summary'])) ?></p>
      <?php endif; ?>
      <?php if (!empty($newsItem['image']['src'])): ?>
        <figure class="news-article-figure">
          <img src="<?= e(asset_url('assets/images/' . $newsItem['image']['src'])) ?>" alt="<?= e(tr($newsItem['image']['alt'] ?? '')) ?>" loading="lazy" decoding="async">
          <?php if (!empty($newsItem['image']['caption'])): ?><figcaption><?= e(tr($newsItem['image']['caption'])) ?></figcaption><?php endif; ?>
        </figure>
      <?php endif; ?>
      <?php if ($body !== []): ?>
        <div class="news-article-body">
          <?php foreach ($body as $paragraph): ?>
            <?php if (is_string($paragraph) && trim($paragraph) !== ''): ?><p><?= e($paragraph) ?></p><?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($publication !== null || $project !== null || $research !== null): ?>
        <div class="news-related">
          <?php if ($publication !== null): ?>
            <section class="news-related-card" aria-labelledby="related-paper-title">
              <h2 id="related-paper-title" class="news-related-label"><?= t('Related paper', 'Kapcsolódó cikk') ?></h2>
              <p class="news-related-title"><a href="<?= e((string) $publication['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e((string) $publication['title']) ?> <span aria-hidden="true">↗</span></a></p>
              <p class="news-related-meta"><?= e((string) $publication['year']) ?> · <?= e((string) $publication['venue']) ?></p>
              <p class="news-related-meta"><?= e((string) $publication['authors']) ?></p>
            </section>
          <?php endif; ?>
          <?php if ($project !== null): ?>
            <section class="news-related-card" aria-labelledby="related-project-title">
              <h2 id="related-project-title" class="news-related-label"><?= t('Related project', 'Kapcsolódó projekt') ?></h2>
              <p class="news-related-title"><a href="<?= e(page_url('projects.php#' . $project['id'])) ?>"><?= e(tr($project['title'])) ?> <span aria-hidden="true">→</span></a></p>
              <p class="news-related-meta"><?= e(tr($project['label'])) ?></p>
            </section>
          <?php endif; ?>
          <?php if ($research !== null && !empty($research['id'])): ?>
            <section class="news-related-card" aria-labelledby="related-research-title">
              <h2 id="related-research-title" class="news-related-label"><?= t('Research area', 'Kutatási terület') ?></h2>
              <p class="news-related-title"><a href="<?= e(page_url('research.php#' . rawurlencode((string) $research['id']))) ?>"><?= e(tr($research['title'] ?? '')) ?> <span aria-hidden="true">→</span></a></p>
            </section>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <p class="news-back"><a class="text-link" href="<?= e(page_url('news.php')) ?>"><span aria-hidden="true">←</span> <?= t('All news', 'Összes hír') ?></a></p>
    </article>

    <?php if ($moreNews !== []): ?>
      <section class="news-more" aria-labelledby="news-more-title">
        <h2 class="news-year-heading" id="news-more-title"><?= t('More news', 'További hírek') ?></h2>
        <?php foreach ($moreNews as $item): ?>
          <article class="news-row" data-category="<?= e((string) $item['category']) ?>">
            <time class="news-row-date" datetime="<?= e((string) $item['date']) ?>">
              <span class="news-row-month"><?= e(format_month_name((string) $item['date'])) ?></span>
              <span class="news-row-year"><?= e(substr((string) $item['date'], 0, 4)) ?></span>
            </time>
            <div class="news-row-body">
              <p class="news-row-meta"><span class="news-chip" data-category="<?= e((string) $item['category']) ?>"><?= e(news_category_label((string) $item['category'])) ?></span></p>
              <h3><a href="<?= e(news_url($item)) ?>"><?= e(tr($item['title'])) ?></a></h3>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
