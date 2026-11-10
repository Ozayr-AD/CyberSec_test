<?php
$pageTitle = 'News';
$activePage = 'news';
$pageHeading = 'News';
$pageIntro = 'Updates, publications, and events from the ELTE Cybersecurity Lab.';
require_once __DIR__ . '/../includes/news-data.php';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="news-archive" aria-label="News archive">
      <?php foreach ($newsItems as $item): ?>
        <article class="news-archive-item" id="news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="news-archive-meta">
            <span class="news-archive-meta-line">
              <span class="card-label"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
              <span aria-hidden="true">·</span>
              <time datetime="<?= htmlspecialchars($item['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time>
            </span>
          </div>
          <h2><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h2>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
