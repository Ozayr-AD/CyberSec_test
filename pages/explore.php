<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Research Explorer', 'Kutatási felfedező');
$activePage = 'explore';
$pageHeading = $pageTitle;
$pageIntro = site_text(
  'Follow the links between research areas, projects, publications, lab members, and open code. Choose a topic to see its connected work.',
  'Fedezd fel a kutatási területek, projektek, publikációk, laboratóriumi tagok és nyílt kód közötti kapcsolatokat. Válassz témát a kapcsolódó munkák megtekintéséhez.'
);
$areas = research_all();
$projects = projects_all();
$publications = publications_all();
$people = team_members('researchers');
$contributors = team_members('developers');
$codebases = codebases_all();
$otherPublications = array_values(array_filter($publications, static fn(array $publication): bool => empty($publication['projects'])));
$otherCodebases = array_values(array_filter($codebases, static fn(array $codebase): bool => empty($codebase['projects']) && empty($codebase['researchAreas'])));
$itemUrl = static fn(string $type, string $id): string => page_url('explore-item.php?type=' . rawurlencode($type) . '&id=' . rawurlencode($id));
$card = static function (string $type, string $title, string $description, string $href): void {
  ?>
  <article class="explorer-card" data-explorer-item data-kind="<?= e($type) ?>" data-search="<?= e($title . ' ' . $description) ?>">
    <span class="card-label"><?= e(ucfirst($type)) ?></span>
    <h3><a href="<?= e($href) ?>"><?= e($title) ?></a></h3>
    <?php if ($description !== ''): ?><p><?= e($description) ?></p><?php endif; ?>
    <a class="text-link" href="<?= e($href) ?>"><?= t('Explore details', 'Részletek') ?> <span aria-hidden="true">→</span></a>
  </article>
  <?php
};
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container research-explorer">
    <div class="explorer-stats" aria-label="<?= t('Research explorer contents', 'A kutatási felfedező tartalma') ?>">
      <span><strong><?= count($areas) ?></strong> <?= t('research areas', 'kutatási terület') ?></span>
      <span><strong><?= count($projects) ?></strong> <?= t('projects', 'projekt') ?></span>
      <span><strong><?= count($publications) ?></strong> <?= t('publications', 'publikáció') ?></span>
      <span><strong><?= count($people) ?></strong> <?= t('researchers', 'kutató') ?></span>
      <span><strong><?= count($codebases) ?></strong> <?= t('codebases', 'kódtár') ?></span>
    </div>
    <div class="explorer-controls" data-explorer-controls hidden>
      <label for="explorer-topic"><?= t('Research topic', 'Kutatási téma') ?></label>
      <select id="explorer-topic" data-explorer-topic>
        <option value="all"><?= t('All topics', 'Minden téma') ?></option>
        <?php foreach ($areas as $area): ?><option value="<?= e((string) $area['id']) ?>"><?= e(tr($area['title'])) ?></option><?php endforeach; ?>
      </select>
      <label for="explorer-search"><?= t('Search the research network', 'Keresés a kutatási hálóban') ?></label>
      <input id="explorer-search" type="search" data-explorer-search placeholder="<?= t('Projects, papers, people, code', 'Projektek, cikkek, kutatók, kód') ?>">
    </div>
    <?php foreach ($areas as $area): ?>
      <?php
      $topicProjects = array_values(array_filter($projects, static fn(array $project): bool => (string) ($project['researchDirection']['id'] ?? '') === (string) $area['id']));
      $projectIds = array_map(static fn(array $project): string => (string) $project['id'], $topicProjects);
      $topicPubs = array_values(array_filter($publications, static fn(array $publication): bool => (bool) array_intersect($projectIds, $publication['projects'] ?? [])));
      $topicPeople = array_values(array_filter($people, static fn(array $person): bool => in_array((string) $area['id'], $person['researchAreas'] ?? [], true)));
      $topicCode = array_values(array_filter($codebases, static fn(array $codebase): bool => (bool) array_intersect($projectIds, $codebase['projects'] ?? []) || in_array((string) $area['id'], $codebase['researchAreas'] ?? [], true)));
      ?>
      <section class="explorer-topic" data-explorer-section data-topic="<?= e((string) $area['id']) ?>" aria-labelledby="explorer-<?= e((string) $area['id']) ?>">
        <div class="explorer-topic-heading">
          <div><p class="card-label"><?= e(tr($area['label'])) ?></p><h2 id="explorer-<?= e((string) $area['id']) ?>"><?= e(tr($area['title'])) ?></h2></div>
          <a class="text-link" href="<?= e($itemUrl('research', (string) $area['id'])) ?>"><?= t('Research area details', 'A kutatási terület részletei') ?> <span aria-hidden="true">→</span></a>
        </div>
        <p class="explorer-topic-intro"><?= e(tr($area['short'])) ?></p>
        <div class="explorer-grid">
          <?php foreach ($topicProjects as $project) $card('project', tr($project['title']), tr($project['description']), $itemUrl('project', (string) $project['id'])); ?>
          <?php foreach ($topicPubs as $publication) $card('publication', (string) $publication['title'], (string) $publication['year'] . ' · ' . $publication['venue'] . ' · ' . $publication['authors'], $itemUrl('publication', (string) $publication['id'])); ?>
          <?php foreach ($topicPeople as $person) $card('person', tr($person['name']), tr($person['role']) . ' · ' . tr($person['text']), $itemUrl('person', (string) $person['id'])); ?>
          <?php foreach ($topicCode as $codebase) $card('codebase', tr($codebase['title']), tr($codebase['description']), $itemUrl('codebase', (string) $codebase['id'])); ?>
        </div>
        <?php if ($topicProjects === [] && $topicPubs === [] && $topicPeople === [] && $topicCode === []): ?>
          <p><?= t('More connected work will be added as relationships are confirmed.', 'A megerősített kapcsolatok alapján további munkákkal bővítjük.') ?></p>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
    <section class="explorer-topic" data-explorer-section data-topic="other" aria-labelledby="explorer-other-title">
      <div class="explorer-topic-heading"><h2 id="explorer-other-title"><?= t('Other publications and code', 'További publikációk és kódok') ?></h2></div>
      <div class="explorer-grid">
        <?php foreach ($otherPublications as $publication) $card('publication', (string) $publication['title'], (string) $publication['year'] . ' · ' . $publication['venue'] . ' · ' . $publication['authors'], $itemUrl('publication', (string) $publication['id'])); ?>
        <?php foreach ($otherCodebases as $codebase) $card('codebase', tr($codebase['title']), tr($codebase['description']), $itemUrl('codebase', (string) $codebase['id'])); ?>
      </div>
    </section>
    <section class="explorer-topic" data-explorer-section data-topic="people" aria-labelledby="explorer-people-title">
      <div class="explorer-topic-heading"><h2 id="explorer-people-title"><?= t('Lab contributors', 'A labor közreműködői') ?></h2></div>
      <div class="explorer-grid"><?php foreach ($contributors as $person) $card('person', tr($person['name']), tr($person['role']) . ' · ' . tr($person['text']), $itemUrl('person', (string) $person['id'])); ?></div>
    </section>
    <p class="explorer-empty" data-explorer-empty hidden role="status"><?= t('No connected items match. Try another topic or search.', 'Nincs egyező kapcsolódó elem. Próbálj másik témát vagy keresést.') ?></p>
  </div>
</main>
<script src="<?= e(versioned_asset_url('assets/js/research-explorer.js')) ?>" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
