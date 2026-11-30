<?php
if (!defined('SITE')) { http_response_code(404); exit; }
/** JSON repositories; stable IDs and ISO dates keep migration to a DB simple. */
function load_content_records(string $name): array
{
  static $cache = [];
  if (isset($cache[$name])) return $cache[$name];
  if (!in_array($name, ['news', 'publications', 'projects', 'research'], true)) return [];
  $path = dirname(__DIR__) . '/data/' . $name . '.json';
  if ($name === 'news' && !is_file($path)) $path = dirname(__DIR__) . '/includes/news-data.json';
  $json = @file_get_contents($path);
  $rows = is_string($json) ? json_decode($json, true) : null;
  if (!is_array($rows)) return $cache[$name] = [];
  usort($rows, static fn($a, $b) => strcmp((string)($b['date_value'] ?? $b['year'] ?? ''), (string)($a['date_value'] ?? $a['year'] ?? '')));
  return $cache[$name] = $rows;
}

function load_news_records(): array { return load_content_records('news'); }

function localized_value(array $row, string $field, string $locale): string
{
  $value = $row[$field][$locale] ?? $row[$field]['en'] ?? '';
  return is_string($value) ? $value : '';
}
