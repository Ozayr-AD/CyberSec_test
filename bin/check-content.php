<?php
/**
 * Checks data/*.json before you upload the site.
 *   php bin/check-content.php
 * Exits with code 1 when there are errors. Command line only.
 */
if (PHP_SAPI !== 'cli') { require __DIR__ . '/../includes/deny.php'; }
define('SITE', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/icons.php';

$root = dirname(__DIR__);
$errors = [];
$warnings = [];

$load = static function (string $name) use ($root, &$errors): array {
  $raw = @file_get_contents($root . '/data/' . $name . '.json');
  $data = is_string($raw) ? json_decode($raw, true) : null;
  if (!is_array($data)) {
    $errors[] = "data/$name.json: missing or invalid JSON (" . json_last_error_msg() . ')';
    return [];
  }
  return $data;
};
$checkText = static function (string $where, array $row, string $field, bool $required = true) use (&$errors, &$warnings): void {
  $value = $row[$field] ?? null;
  if (!is_array($value) || trim((string) ($value['en'] ?? '')) === '') {
    if ($required) $errors[] = "$where: \"$field\" needs non-empty English and Hungarian text";
    return;
  }
  if (trim((string) ($value['hu'] ?? '')) === '') $errors[] = "$where: \"$field\" needs non-empty Hungarian text";
};
$checkDate = static function (string $where, mixed $value, bool $allowMonth = true) use (&$errors): void {
  $date = is_string($value) ? $value : '';
  $format = $allowMonth && preg_match('/^\d{4}-\d{2}$/', $date) ? '!Y-m' : '!Y-m-d';
  $parsed = DateTimeImmutable::createFromFormat($format, $date);
  $valid = $parsed !== false && $parsed->format(substr($format, 1)) === $date;
  if (!$valid) $errors[] = "$where: date must be a real " . ($allowMonth ? 'YYYY-MM or YYYY-MM-DD' : 'YYYY-MM-DD') . ' date';
};
$localImageExists = static function (mixed $path) use ($root): bool {
  if (!is_string($path) || $path === '' || str_contains($path, "\\") || str_starts_with($path, '/')) return false;
  $assetRoot = realpath($root . '/assets/images');
  $file = realpath($root . '/assets/images/' . $path);
  return $assetRoot !== false && $file !== false && str_starts_with($file, $assetRoot . DIRECTORY_SEPARATOR) && is_file($file);
};
$checkIds = static function (string $file, array $rows, string $pattern = '/^[a-z0-9-]+$/') use (&$errors): void {
  $seen = [];
  foreach ($rows as $index => $row) {
    $id = is_array($row) ? (string) ($row['id'] ?? '') : '';
    if (!preg_match($pattern, $id)) $errors[] = "$file #$index: \"id\" is missing or has invalid characters";
    elseif (isset($seen[$id])) $errors[] = "$file: duplicate id \"$id\"";
    $seen[$id] = true;
  }
};

/* news.json */
$news = $load('news');
$checkIds('news.json', $news);
$categories = array_keys(news_categories());
foreach ($news as $index => $item) {
  $where = 'news.json "' . ($item['id'] ?? "#$index") . '"';
  $checkDate($where, $item['date'] ?? null);
  if (!in_array($item['category'] ?? '', $categories, true)) $errors[] = "$where: unknown category (use " . implode(', ', $categories) . ')';
  if (!in_array($item['status'] ?? 'published', ['published', 'hidden', 'draft'], true)) $errors[] = "$where: \"status\" must be published, hidden, or draft";
  $checkText($where, $item, 'title');
  $checkText($where, $item, 'summary');
  if (isset($item['location'])) $checkText($where, $item, 'location');
  if (is_array($item['image'] ?? null)) {
    foreach (['alt', 'caption'] as $imageField) {
      if (isset($item['image'][$imageField])) $checkText($where . ' image', $item['image'], $imageField);
    }
  }
  if (isset($item['body'])) {
    $bodyEnglish = $item['body']['en'] ?? null;
    $isParagraphList = static fn($list): bool => is_array($list) && $list !== [] && array_filter($list, static fn($paragraph): bool => !is_string($paragraph) || trim($paragraph) === '') === [];
    if (!$isParagraphList($bodyEnglish)) $errors[] = "$where: \"body\" needs \"en\" as a list of non-empty paragraphs";
    if (!$isParagraphList($item['body']['hu'] ?? null)) $errors[] = "$where: \"body\" needs Hungarian paragraphs";
  }
  if (isset($item['image']['src']) && !$localImageExists($item['image']['src'])) $errors[] = "$where: image path must point to a local file under assets/images/";
  if (!empty($item['related']['publication']) && publication_find((string) $item['related']['publication']) === null) $errors[] = "$where: related publication not found";
  if (!empty($item['related']['project']) && project_find((string) $item['related']['project']) === null) $errors[] = "$where: related project not found";
  if (preg_match_all('/./u', tr($item['title'] ?? '')) > 90) $warnings[] = "$where: title is long; keep headlines under about 70 characters";
}

/* publications.json */
$publications = $load('publications');
$projectIds = array_map(static fn(array $project): string => (string) ($project['id'] ?? ''), content_load('projects'));
$checkIds('publications.json', $publications, '/^[a-z0-9-]+$/');
foreach ($publications as $index => $publication) {
  $where = 'publications.json "' . ($publication['id'] ?? "#$index") . '"';
  if (!is_int($publication['year'] ?? null)) $errors[] = "$where: \"year\" must be a number";
  if (!in_array($publication['type'] ?? '', ['journal', 'conference'], true)) $errors[] = "$where: \"type\" must be journal or conference";
  foreach (['venue', 'title', 'authors'] as $field) {
    if (trim((string) ($publication[$field] ?? '')) === '') $errors[] = "$where: \"$field\" is empty";
  }
  if (!str_starts_with((string) ($publication['url'] ?? ''), 'https://')) $errors[] = "$where: \"url\" must start with https://";
  if (isset($publication['date'])) $checkDate($where, $publication['date'], false);
  if (isset($publication['projects']) && !is_array($publication['projects'])) $errors[] = "$where: \"projects\" must be a list of project IDs";
  foreach (is_array($publication['projects'] ?? null) ? $publication['projects'] : [] as $projectId) {
    if (!is_string($projectId) || !in_array($projectId, $projectIds, true)) $errors[] = "$where: unknown related project ID";
  }
}

/* projects.json and research.json */
foreach (['projects' => ['label', 'title', 'description', 'audience', 'aim'], 'research' => ['label', 'title', 'short', 'description']] as $file => $fields) {
  $rows = $load($file);
  $checkIds("$file.json", $rows);
  foreach ($rows as $index => $row) {
    $where = "$file.json \"" . ($row['id'] ?? "#$index") . '"';
    foreach ($fields as $field) $checkText($where, $row, $field);
    if ($file === 'projects') {
      $directionId = (string) ($row['researchDirection']['id'] ?? '');
      $researchIds = array_map(static fn(array $area): string => (string) ($area['id'] ?? ''), content_load('research'));
      if ($directionId === '' || !in_array($directionId, $researchIds, true)) $errors[] = "$where: researchDirection.id must reference research.json";
    }
    if ($file === 'research' && research_icon((string) ($row['icon'] ?? '')) === '') $errors[] = "$where: unknown icon";
    foreach ($row['directions'] ?? [] as $directionIndex => $direction) $checkText("$where direction " . ($directionIndex + 1), ['text' => $direction], 'text');
  }
}

/* team.json and students.json */
$team = $load('team');
$checkIds('team.json', $team);
foreach ($team as $index => $member) {
  $where = 'team.json "' . ($member['id'] ?? "#$index") . '"';
  if (!in_array($member['group'] ?? '', ['researchers', 'developers'], true)) $errors[] = "$where: \"group\" must be researchers or developers";
  foreach (['name', 'role', 'text'] as $field) $checkText($where, $member, $field);
  $photo = (string) ($member['photo'] ?? '');
  if ($photo !== '' && !$localImageExists($photo)) $errors[] = "$where: photo path must point to a local file under assets/images/";
  if ($photo === '' && trim((string) ($member['initials'] ?? '')) === '') $errors[] = "$where: needs a \"photo\" or \"initials\"";
  if (($member['url'] ?? '') !== '' && !str_starts_with((string) $member['url'], 'https://')) $errors[] = "$where: \"url\" must start with https://";
  $researchIds = array_map(static fn(array $area): string => (string) ($area['id'] ?? ''), content_load('research'));
  if (isset($member['researchAreas']) && !is_array($member['researchAreas'])) $errors[] = "$where: \"researchAreas\" must be a list of research IDs";
  foreach (is_array($member['researchAreas'] ?? null) ? $member['researchAreas'] : [] as $researchId) {
    if (!is_string($researchId) || !in_array($researchId, $researchIds, true)) $errors[] = "$where: unknown research area ID";
  }
}
foreach ($load('students') as $index => $student) {
  if (!is_string($student) || trim($student) === '') $errors[] = "students.json #$index: every entry must be a non-empty name";
}

/* codebases.json */
$codebases = $load('codebases');
$checkIds('codebases.json', $codebases);
foreach ($codebases as $index => $codebase) {
  $where = 'codebases.json "' . ($codebase['id'] ?? "#$index") . '"';
  foreach (['label', 'title', 'description'] as $field) $checkText($where, $codebase, $field);
  if (!str_starts_with((string) ($codebase['repository'] ?? ''), 'https://')) $errors[] = "$where: \"repository\" must start with https://";
  if (isset($codebase['projects']) && !is_array($codebase['projects'])) $errors[] = "$where: \"projects\" must be a list of project IDs";
  foreach (is_array($codebase['projects'] ?? null) ? $codebase['projects'] : [] as $projectId) {
    if (!is_string($projectId) || !in_array($projectId, $projectIds, true)) $errors[] = "$where: unknown related project ID";
  }
  $researchIds = array_map(static fn(array $area): string => (string) ($area['id'] ?? ''), content_load('research'));
  if (isset($codebase['researchAreas']) && !is_array($codebase['researchAreas'])) $errors[] = "$where: \"researchAreas\" must be a list of research IDs";
  foreach (is_array($codebase['researchAreas'] ?? null) ? $codebase['researchAreas'] : [] as $researchId) {
    if (!is_string($researchId) || !in_array($researchId, $researchIds, true)) $errors[] = "$where: unknown research area ID";
  }
}

/* gallery.json */
$gallery = $load('gallery');
$checkIds('gallery.json', $gallery);
foreach ($gallery as $index => $photo) {
  $where = 'gallery.json "' . ($photo['id'] ?? "#$index") . '"';
  foreach (['caption', 'category'] as $field) $checkText($where, $photo, $field);
  if (!in_array($photo['layout'] ?? '', ['standard', 'wide', 'tall'], true)) $errors[] = "$where: \"layout\" must be standard, wide, or tall";
  foreach (['gallery/', 'gallery/thumbs/'] as $folder) {
    if (!$localImageExists($folder . (string) ($photo['file'] ?? ''))) $errors[] = "$where: missing or invalid local image assets/images/$folder" . ($photo['file'] ?? '');
  }
  $avif = 'gallery/thumbs/' . preg_replace('/\.[^.]+$/', '.avif', (string) ($photo['file'] ?? ''));
  if (!$localImageExists($avif)) $warnings[] = "$where: no assets/images/$avif, so the gallery loads the larger JPG";
}

/* gauntlet.json */
$gauntlet = $load('gauntlet');
$checkIds('gauntlet.json', $gauntlet);
foreach ($gauntlet as $index => $round) {
  $where = 'gauntlet.json "' . ($round['id'] ?? "#$index") . '"';
  foreach (['topic', 'scenario', 'question', 'explanation'] as $field) $checkText($where, $round, $field);
  $options = is_array($round['options'] ?? null) ? $round['options'] : [];
  if (count($options) < 2) $errors[] = "$where: \"options\" needs at least two answers";
  foreach ($options as $number => $option) $checkText("$where option " . ($number + 1), ['text' => $option], 'text');
  $correct = count(array_filter($options, static fn($option): bool => ($option['correct'] ?? false) === true));
  if ($correct !== 1) $errors[] = "$where: exactly one option needs \"correct\": true (found $correct)";
}

/* semester.json */
$semester = $load('semester');
foreach ($semester['dates'] ?? [] as $index => $row) {
  $where = 'semester.json date #' . ($index + 1);
  $checkDate($where, $row['date'] ?? null, false);
  $checkText($where, $row, 'label');
}

foreach ($warnings as $warning) fwrite(STDOUT, "warning: $warning\n");
foreach ($errors as $error) fwrite(STDERR, "ERROR: $error\n");
fwrite(STDOUT, sprintf("%d error(s), %d warning(s)\n", count($errors), count($warnings)));
exit($errors === [] ? 0 : 1);
