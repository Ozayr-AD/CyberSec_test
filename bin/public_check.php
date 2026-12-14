<?php
declare(strict_types=1);

/*
 * Developer check: can visitors open files in the folder ABOVE the site's main folder?
 * Kept in bin/, where it is blocked. To use it on a server:
 *
 *   ../check_private_data.txt   <- create it one folder above the main folder, with the
 *                                  MARKER below as its first line. Stands in for
 *                                  data/, includes/, config/ ... in a public/ layout.
 *   public_check.php            <- copy this file into the main folder
 *
 * On cyberseclab.elte.hu it then opens at /public_check.php. Read the result, then
 * delete both files from the server again. Never commit a copy in the main folder:
 * bin/test-site.php fails on it.
 */

if (basename(__DIR__) === 'bin') { require __DIR__ . '/../includes/deny.php'; }

const DATA_FILE = 'check_private_data.txt';
const MARKER = 'PRIVATE-DATA-CHECK-3f9c2a71'; // first line of ../check_private_data.txt

$nonce = base64_encode(random_bytes(16));
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; style-src 'nonce-$nonce'; script-src 'nonce-$nonce'; connect-src 'self'; img-src 'self'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'");

function e(string $text): string
{
  return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url_parent(string $path): string
{
  return rtrim(str_replace('\\', '/', dirname($path)), '/');
}

// Check 1, on the server: PHP reads the file straight from disk.
$dataPath = dirname(__DIR__) . '/' . DATA_FILE;
$phpCanRead = is_readable($dataPath) && str_contains((string) file_get_contents($dataPath), MARKER);
$phpProblem = ini_get('open_basedir') ? 'No: PHP is limited to certain folders (open_basedir)' : 'No: file missing or unreadable';

// Web addresses for checks 2 and 3, worked out from this page's own address.
$siteUrl = url_parent((string) ($_SERVER['SCRIPT_NAME'] ?? '/public_check.php')); // '' on cyberseclab.elte.hu
$upperUrl = url_parent($siteUrl) . '/';
$dataUrl = $upperUrl . DATA_FILE;
// At the top of the website (cyberseclab.elte.hu/public_check.php) the folder above has no web address.
$atWebRoot = $siteUrl === '';
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Private data check</title>
<style nonce="<?= e($nonce) ?>">
  body { font: 16px/1.5 system-ui, sans-serif; max-width: 46rem; margin: 2rem auto; padding: 0 1rem; color: #18363a; }
  table { border-collapse: collapse; width: 100%; margin: 1.5rem 0; }
  th, td { text-align: left; padding: .5rem .75rem; border-bottom: 1px solid #d6e6e6; vertical-align: top; }
  .good { color: #0a6b2f; font-weight: 600; }
  .bad { color: #b3261e; font-weight: 600; }
  .unknown { color: #53676a; }
  #verdict { padding: .75rem 1rem; border-left: 4px solid currentColor; background: #f4f8f8; }
</style>
</head>
<body>
<h1>Can visitors open files above the site's main folder?</h1>
<p>This page reads <code>../<?= e(DATA_FILE) ?></code> from disk, then asks your browser to open the same file over the web.</p>

<table>
  <thead>
    <tr><th scope="col">Check</th><th scope="col">Result</th></tr>
  </thead>
  <tbody>
    <tr>
      <td>1. PHP can read <code>../<?= e(DATA_FILE) ?></code> from disk</td>
      <td class="<?= $phpCanRead ? 'good' : 'bad' ?>"><?= $phpCanRead ? 'Yes' : e($phpProblem) ?></td>
    </tr>
    <tr>
      <td>2. A browser can open <a href="<?= e($dataUrl) ?>"><code><?= e($dataUrl) ?></code></a></td>
      <td id="web-file" class="unknown">Checking…</td>
    </tr>
    <tr>
      <?php if ($atWebRoot): ?>
        <td>3. The folder above the main folder has a web address</td>
        <td class="good">No: this page is at the top of the website</td>
      <?php else: ?>
        <td>3. A browser can list the files in <a href="<?= e($upperUrl) ?>"><code><?= e($upperUrl) ?></code></a></td>
        <td id="web-list" class="unknown">Checking…</td>
      <?php endif; ?>
    </tr>
  </tbody>
</table>

<p id="verdict" class="unknown" role="status">Checking…</p>
<noscript><p>JavaScript is off, so the browser checks cannot run. Open the links yourself: if you see the file's text or a list of files, the folder above the main folder is reachable from the web.</p></noscript>

<script nonce="<?= e($nonce) ?>">
(async () => {
  const upperUrl = <?= json_encode($upperUrl, $jsonFlags) ?>;
  const dataFile = <?= json_encode(DATA_FILE, $jsonFlags) ?>;
  const marker = <?= json_encode(MARKER, $jsonFlags) ?>;
  const phpCanRead = <?= $phpCanRead ? 'true' : 'false' ?>;

  const probe = async (url) => {
    try {
      const response = await fetch(url, { cache: 'no-store' });
      return { status: response.status, body: await response.text() };
    } catch {
      return { status: 0, body: '' };
    }
  };
  const show = (id, state, text) => {
    const element = document.getElementById(id);
    element.className = state;
    element.textContent = text;
  };
  const answer = (status) => (status === 0 ? 'no answer' : 'HTTP ' + status);

  const file = await probe(upperUrl + dataFile);
  const fileOpen = file.status === 200 && file.body.includes(marker);
  show('web-file', fileOpen ? 'bad' : file.status === 0 ? 'unknown' : 'good',
    fileOpen ? 'Yes: EXPOSED (HTTP 200)'
      : file.status === 200 ? 'No (HTTP 200, but a different page came back)'
      : 'No (' + answer(file.status) + ')');

  if (document.getElementById('web-list')) {
    const folder = await probe(upperUrl);
    const listed = folder.status === 200 && folder.body.includes(dataFile);
    show('web-list', listed ? 'bad' : folder.status === 0 ? 'unknown' : 'good',
      listed ? 'Yes: the file list is visible (HTTP 200)' : 'No (' + answer(folder.status) + ')');
  }

  if (fileOpen) {
    show('verdict', 'bad', 'Exposed. On this host, files above the main folder can be opened from the web. Hide them by having the server\'s document root point at the main folder, or keep them in a folder of their own that has a .htaccess with "Require all denied".');
  } else if (file.status === 0) {
    show('verdict', 'unknown', 'Not decided: the browser got no answer. Open the link in check 2 yourself.');
  } else if (!phpCanRead) {
    show('verdict', 'bad', 'Not decided: visitors cannot open the file, but PHP cannot read it either. Check that ' + dataFile + ' was uploaded one folder above the main folder.');
  } else {
    show('verdict', 'good', 'Hidden. PHP can read the folder above the main folder, and visitors cannot open it. Private files can live there on this host.');
  }
})();
</script>
</body>
</html>
