<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Research', 'Kutatás');
$activePage = 'research';
$pageHeading = site_text('Research Areas', 'Kutatási területek');
$pageIntro = site_text(
  'Our lab studies how to build secure, privacy-preserving, and trustworthy digital systems. We combine theoretical foundations with practical experimentation, including attack analysis, protocol design, implementation, and security evaluation.',
  'Laboratóriumunk azt kutatja, hogyan építhetők biztonságos, adatvédelmet biztosító és megbízható digitális rendszerek. Az elméleti alapokat gyakorlati kísérletezéssel ötvözzük, beleértve a támadáselemzést, a protokolltervezést, a megvalósítást és a biztonsági értékelést.'
);
$researchAreas = research_all();
$projects = projects_all();
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <?php foreach ($researchAreas as $index => $area): ?>
        <article class="content-card" id="<?= e((string) $area['id']) ?>">
          <span class="card-label"><?= sprintf('%02d', $index + 1) ?> · <?= e(tr($area['label'])) ?></span>
          <h2><?= e(tr($area['title'])) ?></h2>
          <p><a class="text-link" href="<?= e(page_url('explore-item.php?type=research&id=' . rawurlencode((string) $area['id']))) ?>"><?= t('Explore connected work', 'Kapcsolódó kutatás megtekintése') ?> <span aria-hidden="true">→</span></a></p>
          <p><?= e(tr($area['description'])) ?></p>
          <?php $direction = is_array($area['direction'] ?? null) ? $area['direction'] : null; ?>
          <?php if ($direction !== null): ?>
            <p><strong><?= e(tr($direction['title'])) ?></strong><br><?= e(tr($direction['summary'])) ?></p>
          <?php endif; ?>
          <?php foreach ($projects as $project): ?>
            <?php if ((string) (($project['researchDirection']['id'] ?? '')) === (string) $area['id']): ?>
              <p><a class="text-link" href="<?= e(page_url('projects.php#' . $project['id'])) ?>"><?= t('View related project', 'Kapcsolódó projekt') ?>: <?= e(tr($project['title'])) ?> <span aria-hidden="true">→</span></a></p>
              <?php break; ?>
            <?php endif; ?>
          <?php endforeach; ?>
        </article>
      <?php endforeach; ?>
    </div>
    <section class="content-section">
      <h2 class="content-heading"><?= t('Research in practice', 'A kutatás a gyakorlatban') ?></h2>
      <p class="content-copy"><?= site_text(
        'Across these areas, we combine protocol design and formal reasoning with implementation, measurement, and adversarial evaluation. See our <a class="text-link" href="' . e(page_url('projects.php')) . '">projects</a> and <a class="text-link" href="' . e(page_url('publications.php')) . '">publications</a> for current work.',
        'Mindezeken a területeken a protokolltervezést és a formális érvelést megvalósítással, méréssel és támadói szemléletű értékeléssel ötvözzük. Aktuális munkáinkat <a class="text-link" href="' . e(page_url('projects.php')) . '">projektjeink</a> és <a class="text-link" href="' . e(page_url('publications.php')) . '">publikációink</a> között találod.'
      ) ?></p>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
