<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
/**
 * Access log.
 *
 * One JSON line per request that reaches PHP, written when the request ends so
 * the final status code is known. Fields: time, ip, method, url, status, event,
 * agent (browser user-agent), referrer. Events:
 *   page       normal page view
 *   not_found  page answered with 404 (unknown news item, hidden page, …)
 *   blocked    direct request to an internal file (includes/, pages/, bin/, logs/)
 *              or to a folder address (assets/, data/, …; see includes/folder-guard.php)
 *   error      server error
 *
 * Files: SITE_LOG_DIR/access-YYYY-MM-DD.php (Budapest time). Each file starts
 * with a PHP line that answers 404, so the log cannot be read over the web.
 * Files older than SITE_LOG_RETENTION_DAYS are deleted when a new day's file is created.
 * Requests the web server answers itself (images, CSS, missing files) never reach
 * PHP and are only in the web server's own log.
 * Read the log with: php bin/access-log.php
 */

/** Registers the logger for this request. Called once from includes/bootstrap.php. */
function access_log_start(): void
{
  static $started = false;
  if ($started || PHP_SAPI === 'cli' || !SITE_ACCESS_LOG_ENABLED) return;
  $started = true;
  register_shutdown_function(static function (): void {
    $error = error_get_last();
    $fatal = $error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true);
    $status = $fatal ? 500 : (int) (http_response_code() ?: 200);
    $event = match (true) {
      defined('SITE_REQUEST_BLOCKED'), defined('SITE_FOLDER_GUARD') => 'blocked',
      $fatal || $status >= 500 => 'error',
      $status === 404 => 'not_found',
      default => 'page',
    };
    access_log_write($event, $status);
  });
}

/** The visitor's IP address (REMOTE_ADDR, or X-Forwarded-For when the request comes from a trusted proxy). */
function access_log_client_ip(): string
{
  $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
  if ($ip !== '' && in_array($ip, SITE_TRUSTED_PROXIES, true)) {
    $forwarded = trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''))[0]);
    if (filter_var($forwarded, FILTER_VALIDATE_IP)) $ip = $forwarded;
  }
  return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'unknown';
}

/** Appends one entry to today's log file. Never breaks the page if the log cannot be written. */
function access_log_write(string $event, int $status): void
{
  if (PHP_SAPI === 'cli' || !SITE_ACCESS_LOG_ENABLED) return;
  $directory = rtrim(SITE_LOG_DIR, '/\\');
  if (!is_dir($directory) && !@mkdir($directory, 0750, true)) return;

  $now = new DateTimeImmutable('now', new DateTimeZone('Europe/Budapest'));
  $file = $directory . '/access-' . $now->format('Y-m-d') . '.php';
  // Byte-based cut; a character split in half is replaced by JSON_INVALID_UTF8_SUBSTITUTE below.
  $clip = static fn(string $value, int $length): string => substr($value, 0, $length);
  $entry = [
    'time' => $now->format(DATE_ATOM),
    'ip' => access_log_client_ip(),
    'method' => $clip((string) ($_SERVER['REQUEST_METHOD'] ?? ''), 10),
    'url' => $clip((string) ($_SERVER['REQUEST_URI'] ?? ''), 500),
    'status' => $status,
    'event' => $event,
    'agent' => $clip((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 300),
    'referrer' => $clip((string) ($_SERVER['HTTP_REFERER'] ?? ''), 300),
  ];
  // JSON_HEX_TAG writes < and > as < / >, so visitor-controlled text (user agent, URL)
  // can never place a PHP tag inside the log file.
  $line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_HEX_TAG);
  if ($line === false) return;

  $isNewFile = !is_file($file);
  $header = $isNewFile ? "<?php http_response_code(404); exit; ?>\n" : '';
  @file_put_contents($file, $header . $line . "\n", FILE_APPEND | LOCK_EX);
  if ($isNewFile) access_log_delete_old($directory, $now);
}

/** Deletes log files older than SITE_LOG_RETENTION_DAYS. */
function access_log_delete_old(string $directory, DateTimeImmutable $now): void
{
  $oldest = $now->modify('-' . max(1, (int) SITE_LOG_RETENTION_DAYS) . ' days')->format('Y-m-d');
  foreach (glob($directory . '/access-*.php') ?: [] as $file) {
    if (preg_match('/access-(\d{4}-\d{2}-\d{2})\.php$/', $file, $match) && $match[1] < $oldest) {
      @unlink($file);
    }
  }
}
