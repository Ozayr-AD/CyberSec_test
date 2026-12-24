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
$researchAreas = research_all();
$allProjects = projects_all();
$topicByProject = [];
$authors = [];
foreach ($allProjects as $project) {
  $topicByProject[(string) $project['id']] = (string) ($project['researchDirection']['id'] ?? '');
}
foreach ($publications as $publication) foreach (explode(',', (string) $publication['authors']) as $author) $authors[trim($author)] = true;
$authors = array_keys($authors);
$authors = array_values(array_filter($authors));
sort($authors, SORT_NATURAL | SORT_FLAG_CASE);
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
    <div class="publication-controls" data-publication-controls hidden>
      <label for="publication-year-filter"><?= t('Year', 'Év') ?></label>
      <select id="publication-year-filter" data-publication-year><option value="all"><?= t('All years', 'Minden év') ?></option><?php foreach (array_keys($publicationsByYear) as $year): ?><option value="<?= e((string) $year) ?>"><?= e((string) $year) ?></option><?php endforeach; ?></select>
      <label for="publication-topic-filter"><?= t('Research topic', 'Kutatási téma') ?></label>
      <select id="publication-topic-filter" data-publication-topic><option value="all"><?= t('All topics', 'Minden téma') ?></option><?php foreach ($researchAreas as $area): ?><option value="<?= e((string) $area['id']) ?>"><?= e(tr($area['title'])) ?></option><?php endforeach; ?></select>
      <label for="publication-project-filter"><?= t('Project', 'Projekt') ?></label>
      <select id="publication-project-filter" data-publication-project><option value="all"><?= t('All projects', 'Minden projekt') ?></option><?php foreach ($allProjects as $project): ?><option value="<?= e((string) $project['id']) ?>"><?= e(tr($project['title'])) ?></option><?php endforeach; ?></select>
      <label for="publication-author-filter"><?= t('Author', 'Szerző') ?></label>
      <select id="publication-author-filter" data-publication-author><option value="all"><?= t('All authors', 'Minden szerző') ?></option><?php foreach ($authors as $author): ?><option value="<?= e($author) ?>"><?= e($author) ?></option><?php endforeach; ?></select>
      <div class="citation-downloads"><button class="btn btn-outline" type="button" data-citation-format="bib"><?= t('Download filtered BibTeX', 'BibTeX letöltése') ?></button><button class="btn btn-outline" type="button" data-citation-format="ris"><?= t('Download filtered RIS', 'RIS letöltése') ?></button></div>
    </div>
    <?php foreach ($publicationsByYear as $year => $yearPublications): ?>
      <section class="publication-year" aria-labelledby="publications-<?= e($year) ?>">
        <h2 class="news-year-heading" id="publications-<?= e($year) ?>"><?= e($year) ?></h2>
        <div class="publication-list">
          <?php foreach ($yearPublications as $publication): ?>
            <?php
            $relatedNews = array_values(array_filter(news_all(), static fn(array $item): bool => (string) ($item['related']['publication'] ?? '') === (string) $publication['id']));
            $relatedProjects = [];
            foreach ($publication['projects'] ?? [] as $projectId) {
              if (($relatedProject = project_find((string) $projectId)) !== null) $relatedProjects[(string) $projectId] = $relatedProject;
            }
            foreach ($relatedNews as $item) {
              $projectId = (string) ($item['related']['project'] ?? '');
              if ($projectId !== '' && ($relatedProject = project_find($projectId)) !== null) $relatedProjects[$projectId] = $relatedProject;
            }
            ?>
            <?php $publicationProjectIds = $publication['projects'] ?? []; $publicationTopicIds = array_values(array_unique(array_filter(array_map(static fn(string $projectId): string => $topicByProject[$projectId] ?? '', $publicationProjectIds)))); ?>
            <article class="content-card publication-item" id="publication-<?= e((string) $publication['id']) ?>" data-publication-item data-id="<?= e((string) $publication['id']) ?>" data-year="<?= e((string) $publication['year']) ?>" data-topics="<?= e(implode(',', $publicationTopicIds)) ?>" data-projects="<?= e(implode(',', $publicationProjectIds)) ?>" data-authors="<?= e((string) $publication['authors']) ?>" data-title="<?= e((string) $publication['title']) ?>" data-venue="<?= e((string) $publication['venue']) ?>" data-type="<?= e((string) $publication['type']) ?>" data-url="<?= e((string) $publication['url']) ?>">
              <span class="card-label"><?= e((string) $publication['venue']) ?><?php $typeLabel = publication_type_label((string) ($publication['type'] ?? '')); if ($typeLabel !== ''): ?> · <?= e($typeLabel) ?><?php endif; ?></span>
              <h3><a href="<?= e(page_url('explore-item.php?type=publication&id=' . rawurlencode((string) $publication['id']))) ?>"><?= e((string) $publication['title']) ?></a></h3>
              <p><a class="publication-meta" href="<?= e((string) $publication['url']) ?>" target="_blank" rel="noopener noreferrer"><?= t('Publisher or preprint page', 'Kiadói vagy preprint oldal') ?> <span aria-hidden="true">↗</span></a></p>
              <p class="publication-meta"><?= e((string) $publication['authors']) ?></p>
              <p><a class="text-link" href="<?= e(page_url('explore-item.php?type=publication&id=' . rawurlencode((string) $publication['id']))) ?>"><?= t('Publication details and connected work', 'Publikációs adatok és kapcsolódó kutatás') ?> <span aria-hidden="true">→</span></a></p>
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
    <p class="publication-empty" data-publication-empty hidden role="status"><?= t('No publications match these filters.', 'Nincs a szűrőknek megfelelő publikáció.') ?></p>
  </div>
</main>
<script src="<?= e(versioned_asset_url('assets/js/publications.js')) ?>" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
