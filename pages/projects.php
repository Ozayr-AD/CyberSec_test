<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Projects', 'Projektek');
$activePage = 'projects';
$pageHeading = site_text('Projects Overview', 'Projektjeink áttekintése');
$pageIntro = site_text(
  'The lab’s projects connect cybersecurity research with practical systems work across B5G networks, distributed machine learning, compliance, and cloud security.',
  'A labor projektjei a kiberbiztonsági kutatást gyakorlati rendszerfejlesztéssel kapcsolják össze a B5G-hálózatok, az elosztott gépi tanulás, a megfelelőség és a felhőbiztonság területén.'
);
$projects = projects_all();
$directionCount = array_sum(array_map(static fn(array $project): int => count($project['directions'] ?? []), $projects));
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="stats-row" aria-label="<?= t('Project overview', 'Projektek áttekintése') ?>">
      <div class="stat-chip"><strong><?= count($projects) ?></strong><?= t('Main projects', 'Kiemelt projekt') ?></div>
      <div class="stat-chip"><strong><?= $directionCount ?></strong><?= t('Project directions', 'Kutatási irány') ?></div>
      <div class="stat-chip"><strong>5G–Cloud</strong><?= t('Connected research systems', 'Összekapcsolt kutatási rendszerek') ?></div>
    </div>
    <div class="content-grid">
      <?php foreach ($projects as $project): ?>
        <article class="content-card" id="<?= e((string) $project['id']) ?>">
          <span class="card-label"><?= e(tr($project['label'])) ?></span>
          <h2><?= e(tr($project['title'])) ?></h2>
          <p><?= e(tr($project['description'])) ?></p>
          <div class="project-outcomes">
            <p><strong><?= t('For:', 'Kinek:') ?></strong> <?= e(tr($project['audience'])) ?></p>
            <p><strong><?= t('Aims to:', 'Célja:') ?></strong> <?= e(tr($project['aim'])) ?></p>
          </div>
          <?php if (!empty($project['directions'])): ?>
            <details>
              <summary><?= t('Project directions', 'Projektirányok') ?></summary>
              <ul>
                <?php foreach ($project['directions'] as $direction): ?>
                  <li><?= e(tr($direction)) ?></li>
                <?php endforeach; ?>
              </ul>
            </details>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
    <section class="content-section">
      <h2 class="content-heading"><?= t('How the projects connect', 'Hogyan kapcsolódnak a projektek') ?></h2>
      <p class="content-copy"><?= t(
        'B5G services increasingly run on cloud platforms, while distributed learning can support privacy-aware detection in mobile networks. Compliance verification spans both cloud configurations and data-driven systems, linking the lab’s project directions into a shared research program.',
        'A B5G-szolgáltatások egyre gyakrabban futnak felhőplatformokon, az elosztott tanulás pedig adatvédelmet biztosító észlelést tesz lehetővé a mobilhálózatokban. A megfelelőség-ellenőrzés a felhőkonfigurációkat és az adatvezérelt rendszereket egyaránt érinti, így a labor projektirányai egységes kutatási programot alkotnak.'
      ) ?></p>
      <p class="content-copy content-copy-spaced"><a class="text-link" href="<?= e(page_url('codebases.php')) ?>"><?= t('Explore related codebases', 'Kapcsolódó kódtárak') ?> <span aria-hidden="true">→</span></a></p>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
