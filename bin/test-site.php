<?php
/**
 * Tests the whole site with one command, so every change is checked the same way.
 *
 *   php bin/test-site.php             starts PHP's built-in server and tests the site
 *                                     in a subfolder, the way it runs on the test host
 *   php bin/test-site.php <address>   tests an uploaded copy instead, for example
 *                                     php bin/test-site.php https://uzairahmad.web.elte.hu/assets/CyberSec_test/
 *   --verbose                         lists every problem (normally the first 12 per check)
 *   --strict                          also fails when a check only has warnings
 *
 * What it checks:
 *   PHP syntax      every .php file compiles
 *   Content data    runs bin/check-content.php
 *   Pages           every page and news item answers as expected, in English and Hungarian
 *   Links           internal links, images, scripts, stylesheets, CSS url() and #anchors work,
 *                   and nothing points outside the site folder (external sites are not contacted)
 *   Languages       lang attribute, language switch, canonical and hreflang addresses,
 *                   Hungarian pages whose heading is still in English
 *   Page structure  one <h1>, title, description, image alt text, unique ids, security headers
 *   Protection      every folder has an index.php guard, folders are never listed,
 *                   internal files answer an empty 404
 *   Sitemap         every sitemap address works and every page and news item is listed
 *   PHP warnings    no warning, notice or error while serving (local server only)
 *   Access log      the requests were logged (local server only); the test's own
 *                   log lines are removed again afterwards
 *
 * Exits with code 1 when a check fails. Command line only.
 */
if (PHP_SAPI !== 'cli') { require __DIR__ . '/../includes/deny.php'; }
// bootstrap.php hides errors for visitors, so a crash while loading it would otherwise end the test silently.
register_shutdown_function(static function (): void {
  $error = error_get_last();
  if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true) && !in_array(ini_get('display_errors'), ['1', 'stderr', 'On', 'on'], true)) {
    fwrite(STDERR, "The test stopped: {$error['message']} in {$error['file']} on line {$error['line']}\n");
  }
});
define('SITE', true);
require __DIR__ . '/../includes/bootstrap.php';
// bootstrap.php hides errors for visitors; the test runner shows its own.
ini_set('display_errors', 'stderr');
error_reporting(E_ALL);

$root = str_replace('\\', '/', dirname(__DIR__));
$startedAt = microtime(true);

/* ---------- Options ---------- */

$verbose = false;
$strict = false;
$target = null;
foreach (array_slice($argv, 1) as $argument) {
  if ($argument === '--verbose' || $argument === '-v') {
    $verbose = true;
  } elseif ($argument === '--strict') {
    $strict = true;
  } elseif ($argument === '--help' || $argument === '-h') {
    preg_match('#/\*\*(.*?)\*/#s', (string) file_get_contents(__FILE__), $match);
    fwrite(STDOUT, trim((string) preg_replace('/^\s*\* ?/m', '', $match[1] ?? '')) . "\n");
    exit(0);
  } elseif (preg_match('#^https?://[^/]+#i', $argument)) {
    $target = rtrim($argument, '/') . '/';
  } else {
    fwrite(STDERR, "Unknown option \"$argument\". Run: php bin/test-site.php --help\n");
    exit(2);
  }
}
if (!class_exists('DOMDocument')) {
  fwrite(STDERR, "This test needs the PHP dom extension.\n");
  exit(2);
}
if ($target !== null && stripos($target, 'https://') === 0 && !extension_loaded('openssl')) {
  fwrite(STDERR, "Testing an https:// address needs the PHP openssl extension (extension=openssl in php.ini).\n");
  exit(2);
}

/* ---------- Helpers ---------- */

/** Absolute address of $reference as seen from $base (RFC 3986 resolution). */
function test_resolve_url(string $reference, string $base): string
{
  $reference = trim($reference);
  if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $reference)) return $reference;
  $parts = parse_url($base) ?: [];
  $scheme = $parts['scheme'] ?? 'http';
  if (str_starts_with($reference, '//')) return $scheme . ':' . $reference;
  $origin = $scheme . '://' . ($parts['host'] ?? '') . (isset($parts['port']) ? ':' . $parts['port'] : '');
  $basePath = $parts['path'] ?? '/';
  $baseQuery = isset($parts['query']) ? '?' . $parts['query'] : '';
  if ($reference === '' || $reference[0] === '#') return $origin . $basePath . $baseQuery . $reference;
  if ($reference[0] === '?') return $origin . $basePath . $reference;
  $cut = strcspn($reference, '?#');
  $path = substr($reference, 0, $cut);
  $suffix = substr($reference, $cut);
  if (!str_starts_with($path, '/')) $path = substr($basePath, 0, (int) strrpos($basePath, '/') + 1) . $path;
  $segments = explode('/', $path);
  $output = [];
  foreach ($segments as $segment) {
    if ($segment === '..') {
      if (count($output) > 1) array_pop($output);
    } elseif ($segment !== '.') {
      $output[] = $segment;
    }
  }
  if (in_array(end($segments), ['.', '..'], true)) $output[] = '';
  return $origin . implode('/', $output) . $suffix;
}

function test_without_fragment(string $url): string
{
  return explode('#', $url, 2)[0];
}

/** Treats "folder/index.php" and "folder/" as the same address. */
function test_normalize(string $url): string
{
  return (string) preg_replace('#/index\.php(?=$|\?)#', '/', test_without_fragment($url));
}

function test_parse_html(string $html): DOMXPath
{
  $document = new DOMDocument();
  $previous = libxml_use_internal_errors(true);
  $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_COMPACT);
  libxml_clear_errors();
  libxml_use_internal_errors($previous);
  return new DOMXPath($document);
}

function test_text(?DOMNode $node): string
{
  return $node === null ? '' : trim((string) preg_replace('/\s+/u', ' ', $node->textContent));
}

/** The address relative links on a page are resolved against (its <base href>, if any). */
function test_document_base(DOMXPath $xpath, string $pageUrl): string
{
  $base = $xpath->query('//base[@href]')->item(0);
  return $base instanceof DOMElement ? test_resolve_url($base->getAttribute('href'), $pageUrl) : $pageUrl;
}

/** Every address a page refers to: links, stylesheets, scripts, images, form targets. */
function test_page_links(DOMXPath $xpath, string $pageUrl): array
{
  $references = [];
  foreach ($xpath->query('//a[@href] | //area[@href] | //link[@href]') as $node) {
    $rel = ' ' . strtolower($node->getAttribute('rel')) . ' ';
    // canonical and hreflang addresses point to the public site; the Languages check tests them.
    if (preg_match('/ (canonical|alternate|preconnect|dns-prefetch) /', $rel)) continue;
    $references[] = $node->getAttribute('href');
  }
  foreach ($xpath->query('//*[@src]') as $node) $references[] = $node->getAttribute('src');
  foreach ($xpath->query('//*[@srcset]') as $node) {
    foreach (explode(',', $node->getAttribute('srcset')) as $candidate) {
      $references[] = preg_split('/\s+/', trim($candidate))[0] ?? '';
    }
  }
  foreach ($xpath->query('//form[@action]') as $node) $references[] = $node->getAttribute('action');
  foreach ($xpath->query('//video[@poster]') as $node) $references[] = $node->getAttribute('poster');

  $base = test_document_base($xpath, $pageUrl);
  $links = [];
  foreach ($references as $reference) {
    if (trim($reference) !== '') $links[] = test_resolve_url($reference, $base);
  }
  return $links;
}

/** Files a stylesheet refers to with url() or @import. */
function test_css_links(string $css, string $cssUrl): array
{
  $css = (string) preg_replace('#/\*.*?\*/#s', '', $css);
  preg_match_all('/url\(\s*([\'"]?)([^\'")]*)\1\s*\)|@import\s+([\'"])([^\'"]+)\3/i', $css, $matches, PREG_SET_ORDER);
  $links = [];
  foreach ($matches as $match) {
    $reference = trim(($match[2] ?? '') !== '' ? $match[2] : ($match[4] ?? ''));
    if ($reference === '' || $reference[0] === '#') continue;
    $links[] = test_resolve_url($reference, $cssUrl);
  }
  return $links;
}

/** Icons listed in a web app manifest. */
function test_manifest_links(string $json, string $manifestUrl): array
{
  $manifest = json_decode($json, true);
  $links = [];
  foreach (is_array($manifest) && is_array($manifest['icons'] ?? null) ? $manifest['icons'] : [] as $icon) {
    if (is_array($icon) && is_string($icon['src'] ?? null) && $icon['src'] !== '') $links[] = test_resolve_url($icon['src'], $manifestUrl);
  }
  return $links;
}

/** Runs commands (argument lists) a few at a time. Returns [exit code, output] for each key. */
function test_run_commands(array $commands, int $parallel = 6): array
{
  $results = [];
  $running = [];
  $waiting = $commands;
  while ($waiting !== [] || $running !== []) {
    while ($waiting !== [] && count($running) < $parallel) {
      $key = array_key_first($waiting);
      $command = $waiting[$key];
      unset($waiting[$key]);
      $process = proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
      if (!is_resource($process)) {
        $results[$key] = [1, 'could not start ' . $command[0]];
        continue;
      }
      fclose($pipes[0]);
      $running[$key] = [$process, $pipes];
    }
    foreach ($running as $key => [$process, $pipes]) {
      $status = proc_get_status($process);
      if ($status['running']) continue;
      $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
      fclose($pipes[1]);
      fclose($pipes[2]);
      proc_close($process);
      $results[$key] = [(int) $status['exitcode'], trim((string) $output)];
      unset($running[$key]);
    }
    if ($running !== []) usleep(5000);
  }
  return $results;
}

/** Collects problems per check and prints one result line per check. */
final class TestReport
{
  private array $failures = [];
  private array $warnings = [];
  private array $totals = ['PASS' => 0, 'WARN' => 0, 'FAIL' => 0, 'SKIP' => 0];

  public function __construct(private bool $verbose) {}

  public function fail(string $message): void { $this->failures[] = $message; }

  public function warn(string $message): void { $this->warnings[] = $message; }

  public function count(string $label): int { return $this->totals[$label]; }

  public function finish(string $check, string $summary, bool $skipped = false): void
  {
    $failures = array_values(array_unique($this->failures));
    $warnings = array_values(array_unique($this->warnings));
    $this->failures = $this->warnings = [];
    $label = $skipped ? 'SKIP' : ($failures !== [] ? 'FAIL' : ($warnings !== [] ? 'WARN' : 'PASS'));
    $this->totals[$label]++;
    fwrite(STDOUT, sprintf("  %s  %-15s %s\n", $label, $check, $summary));
    foreach ([['x', $failures], ['!', $warnings]] as [$mark, $messages]) {
      $shown = $this->verbose ? $messages : array_slice($messages, 0, 12);
      foreach ($shown as $message) fwrite(STDOUT, "        $mark $message\n");
      if (count($messages) > count($shown)) {
        fwrite(STDOUT, '        ... and ' . (count($messages) - count($shown)) . " more (add --verbose to see all)\n");
      }
    }
  }
}

/** Fetches addresses once each, without following redirects; files PHP messages under the address that caused them. */
final class TestClient
{
  private array $cache = [];
  /** @var list<array{0: string, 1: string}> [address, message] */
  public array $phpMessages = [];
  public int $requests = 0;
  private int $logOffset = 0;

  /**
   * $missingOnDisk (local server only) tells whether Apache would answer 404 for an address.
   * PHP's built-in server answers a missing file with a parent folder's index.php and 200,
   * which would hide broken links, so those addresses are answered with 404 here instead.
   */
  public function __construct(private ?string $errorLog, private ?Closure $missingOnDisk = null) {}

  /** @return array{status: int, headers: array<string, string>, body: string} */
  public function get(string $url): array
  {
    $url = test_without_fragment($url);
    if (isset($this->cache[$url])) return $this->cache[$url];
    if ($this->missingOnDisk !== null && ($this->missingOnDisk)($url)) {
      return $this->cache[$url] = ['status' => 404, 'headers' => ['content-type' => 'text/plain'], 'body' => 'Not Found'];
    }
    $this->requests++;
    $context = stream_context_create(['http' => [
      'method' => 'GET',
      'ignore_errors' => true,
      'follow_location' => 0,
      'timeout' => 30,
      'header' => "User-Agent: elte-cybersec-site-test\r\n",
    ]]);
    $status = 0;
    $headers = [];
    $body = '';
    $stream = @fopen($url, 'rb', false, $context);
    if ($stream !== false) {
      $body = (string) stream_get_contents($stream);
      foreach (stream_get_meta_data($stream)['wrapper_data'] ?? [] as $line) {
        $line = (string) $line;
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $match)) {
          $status = (int) $match[1];
          $headers = [];
        } elseif (str_contains($line, ':')) {
          [$name, $value] = explode(':', $line, 2);
          $headers[strtolower(trim($name))] = trim($value);
        }
      }
      fclose($stream);
    }
    $this->collectPhpMessages($url);
    return $this->cache[$url] = ['status' => $status, 'headers' => $headers, 'body' => $body];
  }

  /** Reads new lines from the local server's PHP error log. */
  public function collectPhpMessages(string $url): void
  {
    if ($this->errorLog === null) return;
    clearstatcache(true, $this->errorLog);
    if ((int) @filesize($this->errorLog) <= $this->logOffset) return;
    $new = (string) @file_get_contents($this->errorLog, false, null, $this->logOffset);
    $this->logOffset += strlen($new);
    foreach (preg_split('/\R/', $new) ?: [] as $line) {
      if (preg_match('/PHP ((?:Fatal|Parse|Recoverable fatal) error|Warning|Notice|Deprecated|User (?:error|warning|notice|deprecated)):\s*(.+)$/i', $line, $match)) {
        $this->phpMessages[] = [$url, $match[1] . ': ' . trim($match[2])];
      }
    }
  }
}

/* ---------- Local server ---------- */

$isLocal = $target === null;
$server = null;
$errorLog = null;
$logDirectory = str_replace('\\', '/', realpath(SITE_LOG_DIR) ?: SITE_LOG_DIR);
$logSnapshot = null; // access log file => size before the test, so the test's own lines can be removed

$cleanup = static function () use (&$server, &$errorLog, &$logSnapshot, $logDirectory): void {
  if (is_resource($server)) {
    proc_terminate($server);
    proc_close($server);
  }
  $server = null;
  if ($errorLog !== null && is_file($errorLog)) @unlink($errorLog);
  $errorLog = null;
  if ($logSnapshot !== null) {
    foreach (glob($logDirectory . '/access-*.php') ?: [] as $file) {
      if (!isset($logSnapshot[$file])) {
        @unlink($file);
        continue;
      }
      clearstatcache(true, $file);
      if ((int) filesize($file) > $logSnapshot[$file] && ($handle = fopen($file, 'r+'))) {
        ftruncate($handle, $logSnapshot[$file]);
        fclose($handle);
      }
    }
    $logSnapshot = null;
  }
};
register_shutdown_function($cleanup);
if (function_exists('sapi_windows_set_ctrl_handler')) {
  sapi_windows_set_ctrl_handler(static function (): void { exit(130); });
} elseif (function_exists('pcntl_async_signals')) {
  pcntl_async_signals(true);
  pcntl_signal(SIGINT, static function (): void { exit(130); });
  pcntl_signal(SIGTERM, static function (): void { exit(143); });
}

if ($isLocal) {
  $probe = @stream_socket_server('tcp://127.0.0.1:0', $errorNumber, $errorText);
  if ($probe === false) {
    fwrite(STDERR, "Could not find a free port for the test server: $errorText\n");
    exit(2);
  }
  $address = (string) stream_socket_get_name($probe, false);
  fclose($probe);
  $errorLog = (string) tempnam(sys_get_temp_dir(), 'site-test-');
  if (SITE_ACCESS_LOG_ENABLED) {
    $logSnapshot = [];
    foreach (glob($logDirectory . '/access-*.php') ?: [] as $file) $logSnapshot[$file] = (int) filesize($file);
  }
  $nullDevice = DIRECTORY_SEPARATOR === '\\' ? 'NUL' : '/dev/null';
  // The folder above the project is the document root, so the site runs in a subfolder as on the test host.
  $server = proc_open(
    [PHP_BINARY, '-d', 'display_errors=0', '-d', 'log_errors=1', '-d', 'error_log=' . $errorLog, '-d', 'error_reporting=-1', '-S', $address, '-t', dirname($root)],
    [0 => ['file', $nullDevice, 'r'], 1 => ['file', $nullDevice, 'w'], 2 => ['file', $nullDevice, 'w']],
    $serverPipes
  );
  $port = (int) substr((string) strrchr($address, ':'), 1);
  $ready = false;
  for ($attempt = 0; $attempt < 50 && is_resource($server) && !$ready; $attempt++) {
    $socket = @fsockopen('127.0.0.1', $port, $errorNumber, $errorText, 0.2);
    if ($socket !== false) {
      fclose($socket);
      $ready = true;
    } else {
      usleep(100000);
    }
  }
  if (!$ready) {
    fwrite(STDERR, "The local PHP server did not start on $address.\n");
    exit(2);
  }
  $target = 'http://' . $address . '/' . rawurlencode(basename($root)) . '/';
  $documentRoot = dirname($root);
  $missingOnDisk = static function (string $url) use ($address, $documentRoot): bool {
    if (!str_starts_with($url, 'http://' . $address . '/')) return false;
    $file = rtrim($documentRoot, '/') . rawurldecode((string) parse_url($url, PHP_URL_PATH));
    if (is_file($file)) return false;
    $folder = rtrim($file, '/');
    return !(is_dir($folder) && (is_file($folder . '/index.php') || is_file($folder . '/index.html')));
  };
}

$client = new TestClient($errorLog, $missingOnDisk ?? null);
$report = new TestReport($verbose);
$origin = (string) preg_replace('#^(https?://[^/]+).*$#i', '$1', $target);
$shortenPaths = static fn(string $text): string => str_replace([$root . '/', str_replace('/', '\\', $root) . '\\'], '', $text);
$short = static function (string $url) use ($target): string {
  if (!str_starts_with($url, $target)) return $url;
  $relative = substr($url, strlen($target));
  return $relative === '' ? '(homepage)' : $relative;
};
$statusText = static fn(int $status): string => $status === 0 ? 'no answer' : (string) $status;
/** Production address (SITE_ORIGIN/...) -> the same page on the tested copy. */
$toLocal = static function (string $url) use ($target): ?string {
  if ($url === SITE_ORIGIN || $url === SITE_ORIGIN . '/') return $target;
  return str_starts_with($url, SITE_ORIGIN . '/') ? $target . substr($url, strlen(SITE_ORIGIN) + 1) : null;
};
$documents = []; // address => DOMXPath for HTML answers, null for anything else
$loadDocument = static function (string $url) use ($client, &$documents): ?DOMXPath {
  $url = test_without_fragment($url);
  if (array_key_exists($url, $documents)) return $documents[$url];
  $response = $client->get($url);
  $isHtml = str_contains(strtolower($response['headers']['content-type'] ?? ''), 'text/html') && trim($response['body']) !== '';
  return $documents[$url] = $isHtml ? test_parse_html($response['body']) : null;
};

fwrite(STDOUT, "Testing $target" . ($isLocal ? ' (local PHP server, PHP ' . PHP_VERSION . ')' : '') . "\n\n");

/* ---------- Project files ---------- */

$projectFiles = [];
$projectFolders = [];
$iterator = new RecursiveIteratorIterator(
  new RecursiveCallbackFilterIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
    static fn(SplFileInfo $item): bool => !str_starts_with($item->getFilename(), '.')
  ),
  RecursiveIteratorIterator::SELF_FIRST
);
foreach ($iterator as $item) {
  $relative = substr(str_replace('\\', '/', $item->getPathname()), strlen($root) + 1);
  if ($item->isDir()) $projectFolders[] = $relative;
  else $projectFiles[] = $relative;
}
sort($projectFiles);
sort($projectFolders);

/* ---------- PHP syntax ---------- */

$lintCommands = [];
foreach ($projectFiles as $file) {
  if (str_ends_with($file, '.php') && !str_starts_with($file, 'logs/access-')) $lintCommands[$file] = [PHP_BINARY, '-l', $root . '/' . $file];
}
foreach (test_run_commands($lintCommands) as $file => [$code, $output]) {
  if ($code !== 0) {
    $firstLine = trim((string) strtok($output, "\n"));
    $report->fail("$file: " . $shortenPaths((string) preg_replace('/^(PHP )?(Parse|Fatal) error:\s*/', '', $firstLine)));
  }
}
$report->finish('PHP syntax', count($lintCommands) . ' files');

/* ---------- Content data ---------- */

[$code, $output] = test_run_commands(['content' => [PHP_BINARY, $root . '/bin/check-content.php']])['content'];
$contentErrors = 0;
foreach (preg_split('/\R/', $output) ?: [] as $line) {
  if (str_starts_with($line, 'ERROR: ')) {
    $report->fail(substr($line, 7));
    $contentErrors++;
  } elseif (str_starts_with($line, 'warning: ')) {
    $report->warn(substr($line, 9));
  }
}
if ($code !== 0 && $contentErrors === 0) $report->fail('bin/check-content.php stopped: ' . $shortenPaths($output));
$report->finish('Content data', 'bin/check-content.php');

/* ---------- Pages ---------- */

$expectedPages = []; // address relative to the site folder => expected status
foreach (glob($root . '/*.php') ?: [] as $file) {
  $name = basename($file);
  $status = match ($name) {
    'tools.php', 'cipher.php', 'security-gauntlet.php' => SITE_MINI_APPS_ENABLED ? 200 : 404,
    'news-item.php', 'explore-item.php' => 404, // detail pages require a valid query ID
    default => 200,
  };
  $address = $name === 'index.php' ? '' : $name;
  $expectedPages[$address] = $status;
  if (is_file($root . '/hu/' . $name)) $expectedPages['hu/' . $address] = $status;
}
foreach (glob($root . '/hu/*.php') ?: [] as $file) {
  $name = basename($file);
  if (!is_file($root . '/' . $name)) $expectedPages['hu/' . ($name === 'index.php' ? '' : $name)] = 200;
}
$newsCount = 0;
foreach (content_load('news') as $item) {
  if (!is_array($item) || !isset($item['id'])) continue;
  $status = ($item['status'] ?? 'published') === 'published' ? 200 : 404;
  $address = 'news-item.php?id=' . rawurlencode((string) $item['id']);
  $expectedPages[$address] = $status;
  if (is_file($root . '/hu/news-item.php')) $expectedPages['hu/' . $address] = $status;
  $newsCount++;
}
$expectedPages['news-item.php?id=no-such-news-item'] = 404;
$detailTypes = [
  'research' => research_all(),
  'project' => projects_all(),
  'publication' => publications_all(),
  'person' => array_merge(team_members('researchers'), team_members('developers')),
  'codebase' => codebases_all(),
];
foreach ($detailTypes as $type => $records) foreach ($records as $record) {
  $address = 'explore-item.php?type=' . rawurlencode($type) . '&id=' . rawurlencode((string) $record['id']);
  $expectedPages[$address] = 200;
  if (is_file($root . '/hu/explore-item.php')) $expectedPages['hu/' . $address] = 200;
}
$expectedPages['explore-item.php?type=unknown&id=missing'] = 404;

$englishPages = 0;
$hungarianPages = 0;
foreach ($expectedPages as $address => $expectedStatus) {
  $url = $target . $address;
  $status = $client->get($url)['status'];
  $loadDocument($url);
  str_starts_with($address, 'hu/') ? $hungarianPages++ : $englishPages++;
  if ($status !== $expectedStatus) $report->fail($short($url) . ": expected $expectedStatus, got " . $statusText($status));
}
$report->finish('Pages', "$englishPages English, $hungarianPages Hungarian (including $newsCount news items and hidden pages)");

/* ---------- Links ---------- */

// Folder addresses show the error page; its stylesheet and links must work from any depth.
foreach ($projectFolders as $folder) {
  if ($folder !== 'hu') $loadDocument($target . $folder . '/');
}
$brokenLinks = [];   // address => ['status' => int, 'from' => [page => true]]
$fragmentLinks = []; // [page, address, fragment]
$crawled = [];
$queue = [];
foreach ($documents as $url => $xpath) {
  if ($xpath !== null) {
    $queue[] = $url;
    $crawled[$url] = true;
  }
}
$linkTotal = 0;
$externalTotal = 0;
while ($queue !== []) {
  $url = array_shift($queue);
  $response = $client->get($url);
  $type = strtolower($response['headers']['content-type'] ?? '');
  $path = (string) parse_url($url, PHP_URL_PATH);
  $children = [];
  if (str_contains($type, 'text/html')) {
    $xpath = $loadDocument($url);
    if ($xpath !== null) $children = test_page_links($xpath, $url);
  } elseif (str_contains($type, 'text/css') || str_ends_with($path, '.css')) {
    $children = test_css_links($response['body'], $url);
  } elseif (str_ends_with($path, '.webmanifest')) {
    $children = test_manifest_links($response['body'], $url);
  }
  foreach ($children as $link) {
    if (preg_match('#^(mailto|tel|javascript|data|blob|about):#i', $link)) continue;
    $linkTotal++;
    $address = test_without_fragment($link);
    if (!str_starts_with($address, $target)) {
      if (str_starts_with($address . '/', $origin . '/')) $report->fail($short($url) . ': link leaves the site folder: ' . $address);
      else $externalTotal++;
      continue;
    }
    $fragment = str_contains($link, '#') ? rawurldecode(substr($link, strpos($link, '#') + 1)) : '';
    if ($fragment !== '') $fragmentLinks[$url . '|' . $link] = [$url, $address, $fragment];
    if ($address === test_without_fragment($url)) continue; // the page itself
    $status = $client->get($address)['status'];
    if ($status !== 200) {
      $brokenLinks[$address]['status'] = $status;
      $brokenLinks[$address]['from'][$short($url)] = true;
      continue;
    }
    if (!isset($crawled[$address])) {
      $crawled[$address] = true;
      $queue[] = $address;
    }
  }
}
foreach ($brokenLinks as $address => $info) {
  $from = array_keys($info['from']);
  $report->fail($short($address) . ' (' . $statusText($info['status']) . '), linked from ' . $from[0] . (count($from) > 1 ? ' and ' . (count($from) - 1) . ' other page(s)' : ''));
}
$idCache = [];
foreach ($fragmentLinks as [$from, $address, $fragment]) {
  if ($fragment === 'top' || isset($brokenLinks[$address])) continue;
  $xpath = $loadDocument($address);
  if ($xpath === null) continue;
  if (!isset($idCache[$address])) {
    $idCache[$address] = [];
    foreach ($xpath->query('//*[@id] | //a[@name]') as $node) {
      $idCache[$address][$node->getAttribute('id')] = true;
      $idCache[$address][$node->getAttribute('name')] = true;
    }
  }
  if (!isset($idCache[$address][$fragment])) $report->fail($short($from) . ": anchor #$fragment does not exist on " . $short($address));
}
$htmlPages = count(array_filter($documents));
$report->finish('Links', "$linkTotal links on $htmlPages pages, " . count($crawled) . ' different addresses' . ($externalTotal > 0 ? "; $externalTotal external links not contacted" : ''));

/* ---------- Languages ---------- */

$languagePages = 0;
$pairs = 0;
$missingHungarian = [];
foreach ($documents as $url => $xpath) {
  if ($xpath === null || !str_starts_with($url, $target)) continue;
  $relative = substr($url, strlen($target));
  $isHungarian = str_starts_with($relative, 'hu/');
  $expectedLanguage = $isHungarian ? 'hu' : 'en';
  $language = (string) ($xpath->query('//html/@lang')->item(0)?->nodeValue ?? '');
  if ($language !== $expectedLanguage) $report->fail($short($url) . ": <html lang=\"$language\">, expected \"$expectedLanguage\"");
  $languagePages++;
  if ($client->get($url)['status'] !== 200 || $xpath->query('//meta[@name="robots"][contains(@content, "noindex")]')->length > 0) continue;

  $pageRelative = $isHungarian ? (string) substr($relative, 3) : $relative;
  $pageFile = (string) parse_url($pageRelative, PHP_URL_PATH);
  if ($pageFile === '') $pageFile = 'index.php';
  if (str_contains($pageFile, '/')) continue; // not a page of the site root

  $canonical = (string) ($xpath->query('//link[@rel="canonical"]/@href')->item(0)?->nodeValue ?? '');
  $canonicalLocal = $canonical !== '' ? $toLocal($canonical) : null;
  if ($canonical === '') $report->fail($short($url) . ': no canonical address');
  elseif ($canonicalLocal === null) $report->fail($short($url) . ": canonical address $canonical does not start with " . SITE_ORIGIN);
  elseif (test_normalize($canonicalLocal) !== test_normalize($url)) $report->fail($short($url) . ': canonical address points to ' . $short($canonicalLocal));

  if (!SITE_HUNGARIAN_ENABLED) continue;
  if (!is_file($root . '/hu/' . $pageFile)) {
    $missingHungarian[$pageFile] = true;
    continue;
  }
  if (!is_file($root . '/' . $pageFile)) {
    $report->fail("hu/$pageFile has no English page");
    continue;
  }
  $englishUrl = $target . $pageRelative;
  $hungarianUrl = $target . 'hu/' . $pageRelative;
  $otherUrl = $isHungarian ? $englishUrl : $hungarianUrl;

  $switch = $xpath->query('//a[contains(concat(" ", normalize-space(@class), " "), " nav-language ")]')->item(0);
  if (!$switch instanceof DOMElement) {
    $report->fail($short($url) . ': no language switch');
  } else {
    $switchUrl = test_resolve_url($switch->getAttribute('href'), test_document_base($xpath, $url));
    if (test_normalize($switchUrl) !== test_normalize($otherUrl)) $report->fail($short($url) . ': language switch points to ' . $short($switchUrl) . ' instead of ' . $short($otherUrl));
  }

  $alternates = [];
  foreach ($xpath->query('//link[@rel="alternate"][@hreflang]') as $link) $alternates[strtolower($link->getAttribute('hreflang'))] = $link->getAttribute('href');
  foreach (['en' => $englishUrl, 'hu' => $hungarianUrl, 'x-default' => $englishUrl] as $hreflang => $expectedUrl) {
    $actual = isset($alternates[$hreflang]) ? $toLocal($alternates[$hreflang]) : null;
    if (!isset($alternates[$hreflang])) $report->fail($short($url) . ": no hreflang=\"$hreflang\" address");
    elseif ($actual === null || test_normalize($actual) !== test_normalize($expectedUrl)) $report->fail($short($url) . ": hreflang=\"$hreflang\" points to " . $alternates[$hreflang]);
  }

  $other = $client->get($otherUrl);
  if ($other['status'] !== 200) {
    $report->fail($short($url) . ': its ' . ($isHungarian ? 'English' : 'Hungarian') . ' version answers ' . $statusText($other['status']));
  } elseif (!$isHungarian) {
    $pairs++;
    $hungarianXpath = $loadDocument($hungarianUrl);
    $englishHeading = test_text($xpath->query('//h1')->item(0));
    parse_str((string) parse_url($url, PHP_URL_QUERY), $queryParameters);
    $hasInvariantName = in_array($queryParameters['type'] ?? '', ['publication', 'person'], true); // official titles and personal names are not translated
    if (!$hasInvariantName && $hungarianXpath !== null && $englishHeading !== '' && $englishHeading === test_text($hungarianXpath->query('//h1')->item(0))) {
      $report->warn("hu/$pageRelative: the <h1> is still in English (\"$englishHeading\")");
    }
  }
}
foreach (array_keys($missingHungarian) as $file) $report->warn("$file has no Hungarian version (hu/$file)");
$report->finish('Languages', "$languagePages pages, $pairs English/Hungarian pairs");

/* ---------- Page structure ---------- */

$socialImages = [];
foreach ($documents as $url => $xpath) {
  if ($xpath === null) continue;
  $response = $client->get($url);
  $where = $short($url);
  if (test_text($xpath->query('//title')->item(0)) === '') $report->fail("$where: empty <title>");
  if (trim((string) ($xpath->query('//meta[@name="description"]/@content')->item(0)?->nodeValue ?? '')) === '') $report->fail("$where: no meta description");
  $headings = $xpath->query('//h1')->length;
  if ($headings !== 1) $report->fail("$where: $headings <h1> headings (expected 1)");
  foreach ($xpath->query('//img[not(@alt)]') as $image) $report->fail("$where: image without alt text (" . $image->getAttribute('src') . ')');
  $ids = [];
  foreach ($xpath->query('//*[@id]') as $node) $ids[$node->getAttribute('id')] = ($ids[$node->getAttribute('id')] ?? 0) + 1;
  foreach ($ids as $id => $times) {
    if ($times > 1) $report->fail("$where: id \"$id\" is used $times times");
  }
  foreach (['content-security-policy' => 'Content-Security-Policy', 'x-content-type-options' => 'X-Content-Type-Options'] as $header => $name) {
    if (!isset($response['headers'][$header])) $report->fail("$where: no $name header");
  }
  if (preg_match('/<b>(?:Warning|Notice|Deprecated|Fatal error|Parse error)<\/b>:|^(?:PHP )?(?:Warning|Notice|Deprecated|Fatal error|Parse error): /m', $response['body'])) {
    $report->fail("$where: a PHP message is printed in the page");
  }
  $socialImage = (string) ($xpath->query('//meta[@property="og:image"]/@content')->item(0)?->nodeValue ?? '');
  if ($socialImage !== '' && !isset($socialImages[$socialImage])) {
    $socialImages[$socialImage] = true;
    $local = $toLocal($socialImage);
    if ($local === null || $client->get($local)['status'] !== 200) $report->fail("$where: social image $socialImage does not exist");
  }
}
$report->finish('Page structure', "$htmlPages pages");

/* ---------- Protection ---------- */

foreach ($projectFolders as $folder) {
  if (!is_file("$root/$folder/index.php")) $report->fail("$folder/ has no index.php, so the web server may list its files");
}
foreach ($projectFolders as $folder) {
  if ($folder === 'hu') continue;
  $response = $client->get($target . $folder . '/');
  if (!in_array($response['status'], [403, 404], true)) $report->fail("$folder/ answers " . $statusText($response['status']) . ' (expected 403 or 404)');
  if (stripos($response['body'], 'Index of /') !== false) $report->fail("$folder/ lists its files");
}
$internalFiles = 0;
foreach ($projectFiles as $file) {
  if (!preg_match('#^(includes|pages|bin|logs)/[^/]+\.php$#', $file) || basename($file) === 'index.php') continue;
  if (!$isLocal && str_starts_with($file, 'logs/access-')) continue; // the server has its own log files
  $internalFiles++;
  $response = $client->get($target . $file);
  if ($isLocal) {
    if ($response['status'] !== 404 || trim($response['body']) !== '') $report->fail("$file answers " . $statusText($response['status']) . (trim($response['body']) !== '' ? ' with content' : '') . ' (expected an empty 404)');
  } elseif (!in_array($response['status'], [403, 404], true)) {
    $report->fail("$file answers " . $statusText($response['status']) . ' (expected 403 or 404)');
  }
}
if ($isLocal) {
  $protectionNote = '; data/*.json and .htaccess are only tested on a real web server';
} else {
  $protectionNote = '';
  foreach (array_merge(['.htaccess'], array_filter($projectFiles, static fn(string $file): bool => str_starts_with($file, 'data/') && str_ends_with($file, '.json'))) as $file) {
    if ($client->get($target . $file)['status'] === 200) $report->warn("$file can be read in a browser; is .htaccess active on the server?");
  }
}
$report->finish('Protection', count($projectFolders) . " folders, $internalFiles internal files" . $protectionNote);

/* ---------- Sitemap ---------- */

$sitemapFile = $root . '/sitemap.xml';
$sitemapCount = 0;
if (!is_file($sitemapFile)) {
  $report->fail('sitemap.xml is missing (run php bin/build-sitemap.php)');
} else {
  preg_match_all('#<loc>([^<]+)</loc>#', (string) file_get_contents($sitemapFile), $matches);
  $listed = [];
  foreach ($matches[1] as $location) {
    $location = html_entity_decode($location, ENT_QUOTES | ENT_XML1, 'UTF-8');
    $sitemapCount++;
    $local = $toLocal($location);
    if ($local === null) {
      $report->fail("$location does not start with " . SITE_ORIGIN);
      continue;
    }
    $listed[test_normalize($local)] = true;
    $status = $client->get($local)['status'];
    if ($status !== 200) $report->fail($short($local) . ' is in sitemap.xml but answers ' . $statusText($status));
  }
  foreach ($expectedPages as $address => $expectedStatus) {
    if ($expectedStatus === 200 && !isset($listed[test_normalize($target . $address)])) {
      $report->warn($short($target . $address) . ' is not in sitemap.xml (run php bin/build-sitemap.php)');
    }
  }
}
$robots = $client->get($target . 'robots.txt')['status'];
if ($robots !== 200) $report->fail('robots.txt answers ' . $statusText($robots));
$report->finish('Sitemap', "$sitemapCount addresses");

/* ---------- PHP warnings ---------- */

if ($isLocal) {
  $client->collectPhpMessages('(after the last request)');
  $grouped = [];
  foreach ($client->phpMessages as [$url, $message]) $grouped[$shortenPaths($message)][$short($url)] = true;
  foreach ($grouped as $message => $urls) {
    $list = array_keys($urls);
    $report->fail($message . ' (' . $list[0] . (count($list) > 1 ? ' and ' . (count($list) - 1) . ' more' : '') . ')');
  }
  $report->finish('PHP warnings', $client->requests . ' requests to the local server');
} else {
  $report->finish('PHP warnings', 'only visible with the local server', true);
}

/* ---------- Access log ---------- */

if (!$isLocal) {
  $report->finish('Access log', 'only checked with the local server', true);
} elseif (!SITE_ACCESS_LOG_ENABLED) {
  $report->finish('Access log', 'switched off in includes/bootstrap.php', true);
} else {
  $events = [];
  $entries = 0;
  foreach (glob($logDirectory . '/access-*.php') ?: [] as $file) {
    $added = (string) file_get_contents($file, false, null, $logSnapshot[$file] ?? 0);
    foreach (preg_split('/\R/', $added) ?: [] as $line) {
      $entry = json_decode($line, true);
      if (!is_array($entry)) continue;
      $entries++;
      $event = (string) ($entry['event'] ?? '');
      $events[$event] = ($events[$event] ?? 0) + 1;
      foreach (['time', 'ip', 'url', 'status', 'event'] as $field) {
        if (!isset($entry[$field])) $report->fail("a log line has no \"$field\"");
      }
    }
  }
  if ($entries === 0) {
    $report->fail('nothing was written to logs/ (can the web server write there?)');
  } else {
    foreach (['page', 'not_found', 'blocked'] as $event) {
      if (empty($events[$event])) $report->fail("no \"$event\" lines were written");
    }
  }
  $cleanup(); // stops the server and removes the test's own log lines
  ksort($events);
  $eventList = implode(', ', array_map(static fn(string $event, int $times): string => "$times $event", array_keys($events), $events));
  $report->finish('Access log', "$entries lines" . ($eventList !== '' ? " ($eventList)" : '') . ', removed again');
}

/* ---------- Result ---------- */

$cleanup();
$checks = array_sum(array_map([$report, 'count'], ['PASS', 'WARN', 'FAIL', 'SKIP']));
$failed = $report->count('FAIL');
$warned = $report->count('WARN');
$seconds = number_format(microtime(true) - $startedAt, 1);
if ($failed === 0 && $warned === 0) {
  $result = "All checks passed";
} else {
  $result = $failed > 0 ? "$failed of $checks checks failed" : 'No check failed';
  if ($warned > 0) $result .= ", $warned with warnings";
}
fwrite(STDOUT, "\n$result ($seconds s, {$client->requests} requests).\n");
exit($failed > 0 || ($strict && $warned > 0) ? 1 : 0);
