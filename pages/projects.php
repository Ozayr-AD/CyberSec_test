<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Projects', 'Projektek');
$activePage = 'projects';
$pageHeading = site_text('Projects Overview', 'Projektjeink áttekintése');
$pageIntro = site_text(
  'The lab’s projects connect cybersecurity research with practical systems work across post-quantum cryptography, blockchain security, cloud and identity, distributed machine learning, formal methods, and next-generation networks.',
  'A labor projektjei a kiberbiztonsági kutatást gyakorlati rendszerfejlesztéssel kapcsolják össze a posztkvantum-kriptográfia, a blokkláncbiztonság, a felhő és az identitás, az elosztott gépi tanulás, a formális módszerek és az új generációs hálózatok területén.'
);
$projects = projects_all();
$directionCount = array_sum(array_map(static fn(array $project): int => count($project['directions'] ?? []), $projects));
$coveredDirections = [];
foreach ($projects as $project) {
  $id = (string) (($project['researchDirection']['id'] ?? ''));
  if ($id !== '') $coveredDirections[$id] = true;
}
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="stats-row" aria-label="<?= t('Project overview', 'Projektek áttekintése') ?>">
      <div class="stat-chip"><strong><?= count($projects) ?></strong><?= t('Main projects', 'Kiemelt projekt') ?></div>
      <div class="stat-chip"><strong><?= $directionCount ?></strong><?= t('Project topics', 'Projekt témakör') ?></div>
      <div class="stat-chip"><strong><?= count($coveredDirections) ?></strong><?= t('Core research areas', 'Fő kutatási terület') ?></div>
    </div>
    <div class="content-grid">
      <?php foreach ($projects as $project): ?>
        <article class="content-card" id="<?= e((string) $project['id']) ?>">
          <span class="card-label"><?= e(tr($project['label'])) ?></span>
          <?php if (isset($project['researchDirection'])): ?>
            <p class="project-research-direction"><strong><?= t('Research area:', 'Kutatási terület:') ?></strong> <?= e(tr($project['researchDirection']['title'])) ?></p>
          <?php endif; ?>
          <h2><a href="<?= e(page_url('explore-item.php?type=project&id=' . rawurlencode((string) $project['id']))) ?>"><?= e(tr($project['title'])) ?></a></h2>
          <p><?= e(tr($project['description'])) ?></p>
          <div class="project-outcomes">
            <p><strong><?= t('For:', 'Kinek:') ?></strong> <?= e(tr($project['audience'])) ?></p>
            <p><strong><?= t('Aims to:', 'Célja:') ?></strong> <?= e(tr($project['aim'])) ?></p>
          </div>
          <p><a class="text-link" href="<?= e(page_url('explore-item.php?type=project&id=' . rawurlencode((string) $project['id']))) ?>"><?= t('View project showcase', 'Projektbemutató megtekintése') ?> <span aria-hidden="true">→</span></a></p>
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
        'The projects form a connected research program: formal and cryptographic foundations support secure protocols, cloud and identity work governs complex systems, and blockchain, machine-learning, and mobile-network projects test those foundations in deployed environments.',
        'A projektek összekapcsolt kutatási programot alkotnak: a formális és kriptográfiai alapok biztonságos protokollokat támogatnak, a felhő- és identitáskutatás összetett rendszereket szabályoz, a blokklánc-, gépi tanulási és mobilhálózati projektek pedig működő környezetben tesztelik ezeket az alapokat.'
      ) ?></p>
      <p class="content-copy content-copy-spaced"><a class="text-link" href="<?= e(page_url('codebases.php')) ?>"><?= t('Explore related codebases', 'Kapcsolódó kódtárak') ?> <span aria-hidden="true">→</span></a></p>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
