<?php
/**
 * Rebuilds sitemap.xml from the page list and the published news items.
 *   php bin/build-sitemap.php
 * Run it after adding news or pages. Command line only.
 */
if (PHP_SAPI !== 'cli') { require __DIR__ . '/../includes/deny.php'; }
define('SITE', true);
require __DIR__ . '/../includes/bootstrap.php';

$root = dirname(__DIR__);
// [file, change frequency, priority]
$pages = [
  ['', 'weekly', '1.0'], ['news.php', 'weekly', '0.9'], ['research.php', 'monthly', '0.8'],
  ['explore.php', 'monthly', '0.9'],
  ['projects.php', 'monthly', '0.8'], ['publications.php', 'monthly', '0.8'], ['team.php', 'monthly', '0.7'],
  ['registration.php', 'monthly', '0.7'], ['partners.php', 'monthly', '0.6'], ['gallery.php', 'monthly', '0.6'],
  ['operations.php', 'monthly', '0.6'], ['codebases.php', 'monthly', '0.6'], ['contact.php', 'yearly', '0.5'],
  ['privacy.php', 'yearly', '0.3'], ['cookies.php', 'yearly', '0.3'],
];
if (SITE_MINI_APPS_ENABLED) array_push($pages, ['tools.php', 'monthly', '0.5'], ['security-gauntlet.php', 'yearly', '0.4'], ['cipher.php', 'yearly', '0.4']);
foreach (news_all() as $item) {
  $pages[] = ['news-item.php?id=' . rawurlencode((string) $item['id']), 'yearly', '0.5'];
}
foreach (research_all() as $item) $pages[] = ['explore-item.php?type=research&id=' . rawurlencode((string) $item['id']), 'monthly', '0.6'];
foreach (projects_all() as $item) $pages[] = ['explore-item.php?type=project&id=' . rawurlencode((string) $item['id']), 'monthly', '0.6'];
foreach (publications_all() as $item) $pages[] = ['explore-item.php?type=publication&id=' . rawurlencode((string) $item['id']), 'yearly', '0.5'];
foreach (array_merge(team_members('researchers'), team_members('developers')) as $item) $pages[] = ['explore-item.php?type=person&id=' . rawurlencode((string) $item['id']), 'yearly', '0.4'];
foreach (codebases_all() as $item) $pages[] = ['explore-item.php?type=codebase&id=' . rawurlencode((string) $item['id']), 'monthly', '0.5'];

$url = static fn(string $locale, string $page): string => SITE_ORIGIN . '/' . ($locale === 'hu' ? 'hu/' : '') . $page;
$xml = static fn(string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

$lines = [
  '<?xml version="1.0" encoding="UTF-8"?>',
  '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">',
];
foreach ($pages as [$page, $frequency, $priority]) {
  $file = strtok($page, '?') ?: 'index.php';
  $hasHungarian = SITE_HUNGARIAN_ENABLED && is_file($root . '/hu/' . $file);
  foreach ($hasHungarian ? ['en', 'hu'] : ['en'] as $locale) {
    $lines[] = '  <url>';
    $lines[] = '    <loc>' . $xml($url($locale, $page)) . '</loc>';
    if ($hasHungarian) {
      $lines[] = '    <xhtml:link rel="alternate" hreflang="en" href="' . $xml($url('en', $page)) . '"/>';
      $lines[] = '    <xhtml:link rel="alternate" hreflang="hu" href="' . $xml($url('hu', $page)) . '"/>';
    }
    $lines[] = '    <changefreq>' . $frequency . '</changefreq>';
    $lines[] = '    <priority>' . $priority . '</priority>';
    $lines[] = '  </url>';
  }
}
$lines[] = '</urlset>';

file_put_contents($root . '/sitemap.xml', implode("\n", $lines) . "\n");
fwrite(STDOUT, 'sitemap.xml written with ' . substr_count(implode("\n", $lines), '<loc>') . " URLs\n");
