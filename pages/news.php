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
    <div class="news-archive" aria-label="Latest From Us">
      <?php foreach ($newsItems as $item): ?>
        <article class="news-archive-item" id="news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="news-archive-meta">
            <time><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time>
            <span class="card-label"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <h2><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h2>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
