<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Publications', 'Publikációk');
$activePage = 'publications';
$pageHeading = site_text('Publications', 'Publikációk');
$pageIntro = site_text(
  'Selected publications from the lab and its collaborators, spanning blockchain security, privacy-preserving systems, applied cryptography, cloud identity, and next-generation networks.',
  'Válogatott publikációk a labortól és partnereitől a blokkláncbiztonság, az adatvédelmet biztosító rendszerek, az alkalmazott kriptográfia, a felhőalapú identitáskezelés és az új generációs hálózatok területéről.'
);
// Records are read from data/publications.json through includes/content-data.php.
$publications = publications_all();
$publicationsByYear = [];
foreach ($publications as $publication) {
  $publicationsByYear[(string) $publication['year']][] = $publication;
}
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <p class="content-copy"><?= e(site_text(count($publications) . ' publications, newest first. Titles link to the publisher or preprint.', count($publications) . ' publikáció, a legújabbal kezdve. A címek a kiadó vagy a preprint oldalára mutatnak.')) ?></p>
    <?php foreach ($publicationsByYear as $year => $yearPublications): ?>
      <section class="publication-year" aria-labelledby="publications-<?= e($year) ?>">
        <h2 class="news-year-heading" id="publications-<?= e($year) ?>"><?= e($year) ?></h2>
        <div class="publication-list">
          <?php foreach ($yearPublications as $publication): ?>
            <?php
            $relatedNews = array_values(array_filter(news_all(), static fn(array $item): bool => (string) ($item['related']['publication'] ?? '') === (string) $publication['id']));
            $relatedProjects = [];
            foreach ($relatedNews as $item) {
              $projectId = (string) ($item['related']['project'] ?? '');
              if ($projectId !== '' && ($relatedProject = project_find($projectId)) !== null) $relatedProjects[$projectId] = $relatedProject;
            }
            ?>
            <article class="content-card publication-item">
              <span class="card-label"><?= e((string) $publication['venue']) ?><?php $typeLabel = publication_type_label((string) ($publication['type'] ?? '')); if ($typeLabel !== ''): ?> · <?= e($typeLabel) ?><?php endif; ?></span>
              <h3><a href="<?= e((string) $publication['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e((string) $publication['title']) ?> <span aria-hidden="true">↗</span></a></h3>
              <p class="publication-meta"><?= e((string) $publication['authors']) ?></p>
              <?php if ($relatedProjects !== [] || $relatedNews !== []): ?>
                <p class="publication-meta">
                  <?= t('Related work:', 'Kapcsolódó kutatás:') ?>
                  <?php foreach (array_values($relatedProjects) as $projectIndex => $project): ?>
                    <a href="<?= e(page_url('projects.php#' . rawurlencode((string) $project['id']))) ?>"><?= e(tr($project['title'])) ?></a><?= $projectIndex < count($relatedProjects) - 1 ? ', ' : '' ?>
                  <?php endforeach; ?>
                  <?php foreach ($relatedNews as $index => $item): ?>
                    <a href="<?= e(news_url($item)) ?>"><?= t('news', 'hír') ?>: <?= e(tr($item['title'])) ?></a><?= $index < count($relatedNews) - 1 ? ', ' : '' ?>
                  <?php endforeach; ?>
                </p>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
