<?php
declare(strict_types=1);

/*
 * Temporary check: can visitors open files in the folder ABOVE public/?
 *
 *   public_data_check/
 *     upper-data.txt        <- stands in for data/, includes/, config/ ...
 *     public/
 *       public_check.php    <- this page
 *
 * On cyberseclab.elte.hu: upload this file to the site's top folder, so it opens
 * at /public_check.php, and upload upper-data.txt to the folder that contains
 * the site's top folder. Read the result, then delete both files from the server.
 */

const MARKER = 'UPPER-DATA-CHECK-3f9c2a71'; // first line of ../upper-data.txt

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function e(string $text): string
{
  return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url_parent(string $path): string
{
  return rtrim(str_replace('\\', '/', dirname($path)), '/');
}

// Check 1, on the server: PHP reads the file straight from disk.
$upperFile = dirname(__DIR__) . '/upper-data.txt';
$phpCanRead = is_readable($upperFile) && str_contains((string) file_get_contents($upperFile), MARKER);

// Web addresses for checks 2 and 3, worked out from this page's own address.
$publicUrl = url_parent((string) ($_SERVER['SCRIPT_NAME'] ?? '/public_check.php')); // .../public_data_check/public
$upperUrl = url_parent($publicUrl) . '/';                                            // .../public_data_check/
$upperFileUrl = $upperUrl . 'upper-data.txt';
// At the top of the website (cyberseclab.elte.hu/public_check.php) the folder above has no web address.
$atWebRoot = $publicUrl === '';
$phpProblem = ini_get('open_basedir') ? 'No: PHP is limited to certain folders (open_basedir)' : 'No: file missing or unreadable';
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Upper folder check</title>
<style>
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
<h1>Can visitors open the folder above <code>public/</code>?</h1>
<p>This page reads <code>../upper-data.txt</code> from disk, then asks your browser to open the same file over the web.</p>

<table>
  <thead>
    <tr><th scope="col">Check</th><th scope="col">Result</th></tr>
  </thead>
  <tbody>
    <tr>
      <td>1. PHP can read <code>../upper-data.txt</code> from disk</td>
      <td class="<?= $phpCanRead ? 'good' : 'bad' ?>"><?= $phpCanRead ? 'Yes' : e($phpProblem) ?></td>
    </tr>
    <tr>
      <td>2. A browser can open <a href="<?= e($upperFileUrl) ?>"><code><?= e($upperFileUrl) ?></code></a></td>
      <td id="web-file" class="unknown">Checking…</td>
    </tr>
    <tr>
      <?php if ($atWebRoot): ?>
        <td>3. The folder above this page has a web address</td>
        <td class="good">No: this page is at the top of the website</td>
      <?php else: ?>
        <td>3. A browser can list the files in <a href="<?= e($upperUrl) ?>"><code><?= e($upperUrl) ?></code></a></td>
        <td id="web-list" class="unknown">Checking…</td>
      <?php endif; ?>
    </tr>
  </tbody>
</table>

<p id="verdict" class="unknown" role="status">Checking…</p>
<noscript><p>JavaScript is off, so checks 2 and 3 cannot run. Open the two links yourself: if you see the file's text or a list of files, the folder above <code>public/</code> is reachable from the web.</p></noscript>

<script>
(async () => {
  const upperUrl = <?= json_encode($upperUrl, $jsonFlags) ?>;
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

  const file = await probe(upperUrl + 'upper-data.txt');
  const fileOpen = file.status === 200 && file.body.includes(marker);
  show('web-file', fileOpen ? 'bad' : file.status === 0 ? 'unknown' : 'good',
    fileOpen ? 'Yes: EXPOSED (HTTP 200)' : 'No (' + answer(file.status) + ')');

  if (document.getElementById('web-list')) {
    const folder = await probe(upperUrl);
    const listed = folder.status === 200 && folder.body.includes('upper-data.txt');
    show('web-list', listed ? 'bad' : folder.status === 0 ? 'unknown' : 'good',
      listed ? 'Yes: the file list is visible (HTTP 200)' : 'No (' + answer(folder.status) + ')');
  }

  if (fileOpen) {
    show('verdict', 'bad', 'Exposed. On this host, files above public/ can be opened from the web. Hide them by pointing the document root at public/, or by adding a .htaccess with "Require all denied" to the upper folder.');
  } else if (file.status === 0) {
    show('verdict', 'unknown', 'Not decided: the browser got no answer. Open the link in check 2 yourself.');
  } else if (!phpCanRead) {
    show('verdict', 'bad', 'Not decided: visitors cannot open the file, but PHP cannot read it either. Check that upper-data.txt was uploaded one folder above public/.');
  } else {
    show('verdict', 'good', 'Hidden. PHP can read the folder above public/, and visitors cannot open it. The public/ layout works on this host.');
  }
})();
</script>
</body>
</html>
