<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Codebases', 'Kódtárak');
$activePage = 'codebases';
$pageHeading = site_text('Codebases', 'Kódtárak');
$pageIntro = site_text(
  'Explore repository-based projects and supporting materials maintained by the ELTE Cybersecurity Lab. Each entry links to its source repository on GitHub.',
  'Fedezd fel az ELTE Kiberbiztonsági Laboratórium által gondozott kódtárakat és kapcsolódó anyagokat. Minden bejegyzés a GitHubon található forráskódra mutat.'
);
// Repositories are read from data/codebases.json through includes/content-data.php.
$codebases = codebases_all();
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <?php foreach ($codebases as $codebase): ?>
        <article class="content-card" id="<?= e((string) $codebase['id']) ?>">
          <span class="card-label"><?= e(tr($codebase['label'])) ?></span>
          <h2><?= e(tr($codebase['title'])) ?></h2>
          <p><?= e(tr($codebase['description'])) ?></p>
          <p><a class="text-link" href="<?= e(page_url('explore-item.php?type=codebase&id=' . rawurlencode((string) $codebase['id']))) ?>"><?= t('Explore connected research', 'Kapcsolódó kutatás megtekintése') ?> <span aria-hidden="true">→</span></a></p>
          <a href="<?= e((string) $codebase['repository']) ?>" target="_blank" rel="noopener noreferrer"><?= t('View repository', 'Kódtár megnyitása') ?> <span aria-hidden="true">↗</span></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
