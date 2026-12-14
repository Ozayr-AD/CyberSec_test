<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
require_once __DIR__ . '/i18n.php';
/**
 * Content repository.
 *
 * Pages never read data files directly; they call the functions below.
 * Files in data/: news, publications, projects, research, team, students,
 * codebases, gallery, semester, gauntlet (all JSON).
 * Every record has a stable "id" (the future primary key), ISO dates, and
 * translatable fields shaped as {"en": "...", "hu": "..."}.
 * To move to a database, replace the body of content_load() (or the
 * *_all() functions) with PDO queries; the pages stay unchanged.
 */

/** Reads one data file from data/. The only function that touches storage. */
function content_load(string $name): array
{
  static $cache = [];
  if (isset($cache[$name])) return $cache[$name];
  if (!in_array($name, ['news', 'publications', 'projects', 'research', 'semester', 'team', 'students', 'codebases', 'gallery', 'gauntlet'], true)) return [];
  $json = @file_get_contents(dirname(__DIR__) . '/data/' . $name . '.json');
  $rows = is_string($json) ? json_decode($json, true) : null;
  return $cache[$name] = is_array($rows) ? $rows : [];
}

/** "text" or {"en": "...", "hu": "..."} -> text in the visitor's language (falls back to English). */
function tr(mixed $value): string
{
  if (is_array($value)) $value = $value[site_locale()] ?? $value['en'] ?? '';
  return is_string($value) ? $value : '';
}

/* ---------- News ---------- */

/** Category keys used in data/news.json, with their labels. */
function news_categories(): array
{
  return [
    'conference' => ['en' => 'Conference', 'hu' => 'Konferencia'],
    'publication' => ['en' => 'Publication', 'hu' => 'Publikáció'],
    'people' => ['en' => 'People', 'hu' => 'Csapat'],
    'community' => ['en' => 'Community', 'hu' => 'Közösség'],
    'tool' => ['en' => 'Tool', 'hu' => 'Eszköz'],
  ];
}

function news_category_label(string $category): string
{
  $categories = news_categories();
  return isset($categories[$category]) ? tr($categories[$category]) : ucfirst($category);
}

/** Published news, newest first. Items with "status": "hidden" or "draft" are left out. */
function news_all(): array
{
  $items = array_filter(
    content_load('news'),
    static fn($item): bool => is_array($item) && ($item['status'] ?? 'published') === 'published'
  );
  usort($items, static fn(array $a, array $b): int => strcmp((string) $b['date'], (string) $a['date']));
  return array_values($items);
}

function news_find(string $id): ?array
{
  foreach (news_all() as $item) {
    if ($item['id'] === $id) return $item;
  }
  return null;
}

function news_url(array $item): string
{
  return page_url('news-item.php?id=' . rawurlencode((string) $item['id']));
}

/* ---------- Publications ---------- */

/** Publications, newest year first (file order is kept within a year). */
function publications_all(): array
{
  $items = array_values(array_filter(content_load('publications'), 'is_array'));
  usort($items, static fn(array $a, array $b): int => (int) $b['year'] <=> (int) $a['year']);
  return $items;
}

function publication_find(string $id): ?array
{
  foreach (content_load('publications') as $publication) {
    if (is_array($publication) && ($publication['id'] ?? '') === $id) return $publication;
  }
  return null;
}

function publication_type_label(string $type): string
{
  return match ($type) {
    'journal' => site_text('Journal article', 'Folyóiratcikk'),
    'conference' => site_text('Conference paper', 'Konferenciacikk'),
    default => '',
  };
}

/* ---------- Projects and research ---------- */

/** Projects in the order written in data/projects.json. */
function projects_all(): array
{
  return array_values(array_filter(content_load('projects'), 'is_array'));
}

function project_find(string $id): ?array
{
  foreach (projects_all() as $project) {
    if (($project['id'] ?? '') === $id) return $project;
  }
  return null;
}

/** Research areas in the order written in data/research.json. */
function research_all(): array
{
  return array_values(array_filter(content_load('research'), 'is_array'));
}

/* ---------- Team, codebases, gallery ---------- */

/** Team members of one group ("researchers" or "developers"), in file order. */
function team_members(string $group): array
{
  return array_values(array_filter(
    content_load('team'),
    static fn($member): bool => is_array($member) && ($member['group'] ?? '') === $group
  ));
}

/** Student and alumni names from data/students.json, in file order. */
function students_all(): array
{
  return array_values(array_map('trim', array_filter(content_load('students'), 'is_string')));
}

/** Code repositories in the order written in data/codebases.json. */
function codebases_all(): array
{
  return array_values(array_filter(content_load('codebases'), 'is_array'));
}

/** Gallery photos in the order written in data/gallery.json. */
function gallery_all(): array
{
  return array_values(array_filter(content_load('gallery'), 'is_array'));
}

/** Security Gauntlet rounds in the order written in data/gauntlet.json. */
function gauntlet_all(): array
{
  return array_values(array_filter(content_load('gauntlet'), 'is_array'));
}

/** [width, height] of an image under assets/images/, or the fallback when it cannot be read. */
function image_size(string $path, array $fallback = [0, 0]): array
{
  $info = @getimagesize(dirname(__DIR__) . '/assets/images/' . ltrim($path, '/'));
  return is_array($info) ? [(int) $info[0], (int) $info[1]] : $fallback;
}

/* ---------- Semester flow ---------- */

/** Current semester information from data/semester.json. */
function semester_info(): array
{
  $semester = content_load('semester');
  $dates = array_values(array_filter($semester['dates'] ?? [], static fn($row): bool => is_array($row) && !empty($row['date'])));
  usort($dates, static fn(array $a, array $b): int => strcmp((string) $a['date'], (string) $b['date']));
  return ['name' => tr($semester['name'] ?? ''), 'dates' => $dates];
}
