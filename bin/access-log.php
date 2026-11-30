<?php
/**
 * Reads the access log (command line only).
 *   php bin/access-log.php                summary of the last 7 days
 *   php bin/access-log.php 2026-11-30     every request on that day
 *   php bin/access-log.php blocked        every blocked attempt still in the log
 *   php bin/access-log.php ip 1.2.3.4     every request from one IP address
 * On a host without SSH, download logs/access-*.php and run this locally.
 */
if (PHP_SAPI !== 'cli') { require __DIR__ . '/../includes/deny.php'; }
define('SITE', true);
require __DIR__ . '/../includes/bootstrap.php';

$command = $argv[1] ?? '';
$files = glob(rtrim(SITE_LOG_DIR, '/\\') . '/access-*.php') ?: [];
sort($files);
if ($files === []) {
  fwrite(STDOUT, 'No access log files in ' . SITE_LOG_DIR . "\n");
  exit(0);
}

$read = static function (string $file): array {
  $rows = [];
  foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
    if ($line[0] !== '{') continue; // skip the protective PHP line
    $row = json_decode($line, true);
    if (is_array($row)) $rows[] = $row;
  }
  return $rows;
};
$readAll = static function () use ($files, $read): array {
  return array_merge(...array_map($read, $files));
};
$printRows = static function (array $rows): void {
  foreach ($rows as $row) {
    printf("%s  %-39s %-6s %3d  %-9s %s\n", substr((string) $row['time'], 0, 19), $row['ip'], $row['method'], $row['status'], $row['event'], $row['url']);
  }
  printf("%d entr%s\n", count($rows), count($rows) === 1 ? 'y' : 'ies');
};
$top = static function (array $rows, string $field, int $limit = 10): array {
  $counts = array_count_values(array_map(static fn(array $row): string => (string) $row[$field], $rows));
  arsort($counts);
  return array_slice($counts, 0, $limit, true);
};

if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $command)) {
  $file = rtrim(SITE_LOG_DIR, '/\\') . "/access-$command.php";
  if (!is_file($file)) { fwrite(STDERR, "No log for $command\n"); exit(1); }
  $printRows($read($file));
  exit(0);
}
if ($command === 'blocked') {
  $printRows(array_values(array_filter($readAll(), static fn(array $row): bool => $row['event'] === 'blocked')));
  exit(0);
}
if ($command === 'ip') {
  $ip = $argv[2] ?? '';
  $printRows(array_values(array_filter($readAll(), static fn(array $row): bool => $row['ip'] === $ip)));
  exit(0);
}

// Summary of the last 7 days.
$recent = array_slice($files, -7);
$rows = array_merge(...array_map($read, $recent));
echo "Requests per day\n";
foreach ($recent as $file) {
  printf("  %s  %6d\n", substr(basename($file), 7, 10), count($read($file)));
}
echo "\nBy event\n";
foreach ($top($rows, 'event') as $event => $count) printf("  %-10s %6d\n", $event, $count);
echo "\nTop IP addresses\n";
foreach ($top($rows, 'ip') as $ip => $count) printf("  %-39s %6d\n", $ip, $count);
$problems = array_values(array_filter($rows, static fn(array $row): bool => $row['event'] !== 'page'));
echo "\nMost requested missing or blocked URLs\n";
foreach ($top($problems, 'url') as $url => $count) printf("  %6d  %s\n", $count, $url);
printf("\nKept for %d days. Details: php bin/access-log.php YYYY-MM-DD | blocked | ip ADDRESS\n", SITE_LOG_RETENTION_DAYS);
