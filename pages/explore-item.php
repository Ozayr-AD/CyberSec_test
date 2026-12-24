<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$type = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$projects = projects_all();
$publications = publications_all();
$research = research_all();
$team = array_merge(team_members('researchers'), team_members('developers'));
$codebases = codebases_all();
$news = news_all();
$person = null;
$codebase = null;
foreach ($team as $member) if (($member['id'] ?? '') === $id) $person = $member;
foreach ($codebases as $entry) if (($entry['id'] ?? '') === $id) $codebase = $entry;
$record = match ($type) {
  'research' => array_values(array_filter($research, static fn(array $item): bool => ($item['id'] ?? '') === $id))[0] ?? null,
  'project' => project_find($id),
  'publication' => publication_find($id),
  'person' => $person,
  'codebase' => $codebase,
  default => null,
};
if ($record === null) {
  require __DIR__ . '/not-found.php';
  return;
}
$title = in_array($type, ['research', 'project', 'person', 'codebase'], true) ? tr($record['title'] ?? $record['name'] ?? '') : (string) ($record['title'] ?? '');
if ($title === '') $title = tr($record['name'] ?? '');
$pageTitle = $title;
$activePage = $type === 'research' ? 'research' : ($type === 'project' ? 'projects' : ($type === 'person' ? 'team' : ($type === 'codebase' ? 'codebases' : 'publications')));
$canonicalPath = 'explore-item.php?type=' . rawurlencode($type) . '&id=' . rawurlencode($id);
$pageBreadcrumb = [[site_text('Research Explorer', 'Kutatási felfedező'), page_url('explore.php')]];
$pageIntro = match ($type) {
  'research' => tr($record['short'] ?? ''),
  'project' => tr($record['label'] ?? ''),
  'publication' => (string) $record['venue'] . ' · ' . (string) $record['year'],
  'person' => tr($record['role'] ?? ''),
  'codebase' => tr($record['label'] ?? ''),
};
$pageHeading = $title;
$normalizeAuthor = static function (string $text): string {
  $text = preg_replace('/^\s*Dr\.?\s*/i', '', $text) ?? $text;
  $ascii = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) : $text;
  return strtolower(trim(preg_replace('/[^a-z0-9]+/i', ' ', $ascii === false ? $text : $ascii) ?? ''));
};
$isAuthor = static function (array $publication, array $member) use ($normalizeAuthor): bool {
  $tokens = preg_split('/\s+/', $normalizeAuthor(tr($member['name'] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
  if (count($tokens) < 2) return false;
  $first = $tokens[0];
  $last = $tokens[count($tokens) - 1];
  foreach (explode(',', (string) ($publication['authors'] ?? '')) as $author) {
    $normalized = $normalizeAuthor($author);
    if (str_contains($normalized, $first) && str_contains($normalized, $last)) return true;
  }
  return false;
};
$authorPeople = static function (array $items) use ($team, $isAuthor): array {
  return array_values(array_filter($team, static function (array $member) use ($items, $isAuthor): bool {
    foreach ($items as $item) if ($isAuthor($item, $member)) return true;
    return false;
  }));
};
$itemUrl = static fn(string $itemType, string $itemId): string => page_url('explore-item.php?type=' . rawurlencode($itemType) . '&id=' . rawurlencode($itemId));
$relatedCard = static function (string $heading, string $itemType, array $items, callable $label, callable $description) use ($itemUrl): void {
  if ($items === []) return;
  ?>
  <section class="detail-section" aria-labelledby="detail-<?= e($itemType) ?>-title">
    <h2 id="detail-<?= e($itemType) ?>-title"><?= e($heading) ?></h2>
    <div class="explorer-grid">
      <?php foreach ($items as $item): ?>
        <article class="explorer-card"><span class="card-label"><?= e(ucfirst($itemType)) ?></span><h3><a href="<?= e($itemUrl($itemType, (string) $item['id'])) ?>"><?= e($label($item)) ?></a></h3><p><?= e($description($item)) ?></p></article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php
};

if ($type === 'research') {
  $relatedProjects = array_values(array_filter($projects, static fn(array $project): bool => (string) ($project['researchDirection']['id'] ?? '') === $id));
  $relatedProjectIds = array_map(static fn(array $project): string => (string) $project['id'], $relatedProjects);
  $relatedPublications = array_values(array_filter($publications, static fn(array $publication): bool => (bool) array_intersect($relatedProjectIds, $publication['projects'] ?? [])));
  $relatedPeople = array_values(array_filter($team, static fn(array $member): bool => in_array($id, $member['researchAreas'] ?? [], true)));
  $relatedCodebases = array_values(array_filter($codebases, static fn(array $entry): bool => (bool) array_intersect($relatedProjectIds, $entry['projects'] ?? [])));
} elseif ($type === 'project') {
  $relatedProjects = [$record];
  $relatedPublications = array_values(array_filter($publications, static fn(array $publication): bool => in_array($id, $publication['projects'] ?? [], true)));
  $relatedPeople = $authorPeople($relatedPublications);
  $relatedCodebases = array_values(array_filter($codebases, static fn(array $entry): bool => in_array($id, $entry['projects'] ?? [], true)));
  $relatedNews = array_values(array_filter($news, static fn(array $item): bool => (string) ($item['related']['project'] ?? '') === $id));
} elseif ($type === 'publication') {
  $relatedProjects = array_values(array_filter($projects, static fn(array $project): bool => in_array((string) $project['id'], $record['projects'] ?? [], true)));
  $relatedPublications = [];
  $relatedPeople = [$authorPeople([$record])];
  $relatedCodebases = array_values(array_filter($codebases, static fn(array $entry): bool => (bool) array_intersect($record['projects'] ?? [], $entry['projects'] ?? [])));
  $relatedNews = array_values(array_filter($news, static fn(array $item): bool => (string) ($item['related']['publication'] ?? '') === $id));
} elseif ($type === 'person') {
  $relatedProjects = [];
  $relatedPublications = array_values(array_filter($publications, fn(array $publication): bool => $isAuthor($publication, $record)));
  $relatedProjectIds = array_values(array_unique(array_merge(...array_map(static fn(array $publication): array => $publication['projects'] ?? [], $relatedPublications ?: [[]]))));
  $relatedProjects = array_values(array_filter($projects, static fn(array $project): bool => in_array((string) $project['id'], $relatedProjectIds, true)));
  $relatedPeople = [];
  $relatedCodebases = array_values(array_filter($codebases, static fn(array $entry): bool => (bool) array_intersect($relatedProjectIds, $entry['projects'] ?? [])));
} else {
  $relatedProjects = array_values(array_filter($projects, static fn(array $project): bool => in_array((string) $project['id'], $record['projects'] ?? [], true)));
  $relatedPublications = array_values(array_filter($publications, static fn(array $publication): bool => (bool) array_intersect($record['projects'] ?? [], $publication['projects'] ?? [])));
  $relatedPeople = $authorPeople($relatedPublications);
  $relatedCodebases = [];
}
$researchIds = [];
foreach ($relatedProjects as $project) if (!empty($project['researchDirection']['id'])) $researchIds[(string) $project['researchDirection']['id']] = true;
$relatedResearch = array_values(array_filter($research, static fn(array $area): bool => isset($researchIds[(string) $area['id']]) || in_array((string) $area['id'], $record['researchAreas'] ?? [], true)));
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container entity-detail">
    <?php if ($type === 'research'): ?>
      <section class="detail-section"><h2><?= t('Research focus', 'Kutatási fókusz') ?></h2><p><?= e(tr($record['description'])) ?></p></section>
      <?php if (!empty($record['direction'])): ?><section class="detail-section"><h2><?= e(tr($record['direction']['title'])) ?></h2><p><?= e(tr($record['direction']['summary'])) ?></p></section><?php endif; ?>
    <?php elseif ($type === 'project'): ?>
      <section class="detail-section"><h2><?= t('Research problem', 'Kutatási probléma') ?></h2><p><?= e(tr($record['description'])) ?></p></section>
      <section class="detail-section"><h2><?= t('Approach', 'Megközelítés') ?></h2><ul class="detail-list"><?php foreach ($record['directions'] ?? [] as $direction): ?><li><?= e(tr($direction)) ?></li><?php endforeach; ?></ul></section>
      <section class="detail-section"><h2><?= t('Project aim and audience', 'Projektcél és célközönség') ?></h2><p><?= e(tr($record['aim'])) ?></p><p><strong><?= t('For:', 'Kinek:') ?></strong> <?= e(tr($record['audience'])) ?></p></section>
      <section class="detail-section"><h2><?= t('Outcomes and evidence', 'Eredmények és bizonyítékok') ?></h2><p><?= t('Published work, repositories, and project updates are linked below when they document this project. The project aim is shown separately from completed results.', 'A projektet dokumentáló publikációkat, kódtárakat és híreket alább kapcsoljuk össze. A projekt célját külön kezeljük az elért eredményektől.') ?></p><div class="explorer-stats"><span><strong><?= count($relatedPublications) ?></strong> <?= t('publications', 'publikáció') ?></span><span><strong><?= count($relatedCodebases) ?></strong> <?= t('repositories', 'kódtár') ?></span><span><strong><?= count($relatedNews) ?></strong> <?= t('updates', 'hír') ?></span></div></section>
    <?php elseif ($type === 'publication'): ?>
      <section class="detail-section publication-detail"><p class="publication-meta"><?= e((string) $record['authors']) ?></p><p><?= e((string) $record['venue']) ?> · <?= e((string) $record['year']) ?> · <?= e(publication_type_label((string) $record['type'])) ?></p><p><a class="btn btn-primary" href="<?= e((string) $record['url']) ?>" target="_blank" rel="noopener noreferrer"><?= t('Open publication', 'Publikáció megnyitása') ?> <span aria-hidden="true">↗</span></a></p></section>
    <?php elseif ($type === 'person'): ?>
      <section class="detail-section person-detail"><h2><?= e(tr($record['role'])) ?></h2><p><?= e(tr($record['text'])) ?></p><?php if (!empty($record['photo'])): ?><?php [$width, $height] = image_size((string) $record['photo'], [320, 320]); ?><img src="<?= e(asset_url('assets/images/' . $record['photo'])) ?>" alt="<?= e(tr($record['name'])) ?>" width="<?= $width ?>" height="<?= $height ?>" loading="lazy" decoding="async"><?php endif; ?><?php if (!empty($record['url'])): ?><p><a href="<?= e((string) $record['url']) ?>" target="_blank" rel="noopener noreferrer"><?= t('Professional profile', 'Szakmai profil') ?> <span aria-hidden="true">↗</span></a></p><?php endif; ?></section>
    <?php else: ?>
      <section class="detail-section"><h2><?= t('Repository overview', 'Kódtár áttekintése') ?></h2><p><?= e(tr($record['description'])) ?></p><p><a class="btn btn-primary" href="<?= e((string) $record['repository']) ?>" target="_blank" rel="noopener noreferrer"><?= t('Open source repository', 'Forráskód megnyitása') ?> <span aria-hidden="true">↗</span></a></p></section>
    <?php endif; ?>
    <?php if ($type === 'project'): $area = is_array($record['researchDirection'] ?? null) ? $record['researchDirection'] : null; if ($area !== null && !empty($area['id'])): ?>
      <p class="project-research-direction"><strong><?= t('Research area:', 'Kutatási terület:') ?></strong> <a href="<?= e($itemUrl('research', (string) $area['id'])) ?>"><?= e(tr($area['title'])) ?></a></p>
    <?php endif; endif; ?>
    <?php if ($type === 'publication' && $relatedPeople[0] !== []): $relatedPeople = $relatedPeople[0]; endif; ?>
    <?php $relatedCard(site_text('Connected projects', 'Kapcsolódó projektek'), 'project', $relatedProjects, static fn(array $item): string => tr($item['title']), static fn(array $item): string => tr($item['label'])); ?>
    <?php $relatedCard(site_text('Research areas', 'Kutatási területek'), 'research', $relatedResearch, static fn(array $item): string => tr($item['title']), static fn(array $item): string => tr($item['short'])); ?>
    <?php $relatedCard(site_text('Publications', 'Publikációk'), 'publication', $relatedPublications, static fn(array $item): string => (string) $item['title'], static fn(array $item): string => (string) $item['year'] . ' · ' . $item['venue'] . ' · ' . $item['authors']); ?>
    <?php $relatedCard(site_text('People', 'Kutatók'), 'person', $relatedPeople, static fn(array $item): string => tr($item['name']), static fn(array $item): string => tr($item['role'])); ?>
    <?php $relatedCard(site_text('Code and resources', 'Kód és kapcsolódó anyagok'), 'codebase', $relatedCodebases, static fn(array $item): string => tr($item['title']), static fn(array $item): string => tr($item['description'])); ?>
    <?php if (!empty($relatedNews)): ?>
      <section class="detail-section" aria-labelledby="detail-news-title"><h2 id="detail-news-title"><?= t('Related news', 'Kapcsolódó hírek') ?></h2><div class="explorer-grid">
        <?php foreach ($relatedNews as $item): ?><article class="explorer-card"><span class="card-label"><?= e(format_month((string) $item['date'])) ?></span><h3><a href="<?= e(news_url($item)) ?>"><?= e(tr($item['title'])) ?></a></h3><p><?= e(tr($item['summary'] ?? '')) ?></p></article><?php endforeach; ?>
      </div></section>
    <?php endif; ?>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
