<?php
/**
 * Shared header and page navigation for the ELTE Cybersecurity Lab.
 */
$pageTitle = $pageTitle ?? 'ELTE Cybersecurity Lab';
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '/');
$scriptPath = str_replace('//', '/', $scriptPath);
$scriptDirectory = rtrim(dirname($scriptPath), '/');
// Page implementations live one level below the public routes. If one is
// requested directly, keep its assets and navigation rooted at the project.
if (basename($scriptDirectory) === 'pages') {
  $scriptDirectory = dirname($scriptDirectory);
}
$defaultBase = ($scriptDirectory === '' || $scriptDirectory === '.') ? '/' : rtrim($scriptDirectory, '/') . '/';
$iconVersion = (string) (@filemtime(__DIR__ . '/assets/icon-favicons/favicon.svg') ?: 1);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestQuery = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
$skipLink = $requestPath . (is_string($requestQuery) && $requestQuery !== '' ? '?' . $requestQuery : '') . '#main-content';
$mountPrefix = ($scriptDirectory === '' || $scriptDirectory === '.') ? '' : rtrim($scriptDirectory, '/');
$locale = null;
if (preg_match('#^' . preg_quote($mountPrefix, '#') . '/(en|hu)(?:/|$)#', $requestPath, $localeMatch)) {
  $locale = $localeMatch[1];
}
$localizedBase = $locale !== null ? $mountPrefix . '/' . $locale . '/' : null;
$base = $localizedBase ?? ($base ?? $defaultBase);
$base = str_replace('\\', '/', (string) $base);
while (str_contains($base, '//')) {
  $base = str_replace('//', '/', $base);
}
if ($base === '') {
  $base = '/';
} elseif ($base[0] !== '/') {
  $base = '/' . $base;
}
$base = ($base === '/') ? '/' : rtrim($base, '/') . '/';
$activePage = $activePage ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<base href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — Eötvös Loránd University</title>
<link rel="icon" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon.ico?v=<?= rawurlencode($iconVersion) ?>" sizes="any">
<link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon.svg?v=<?= rawurlencode($iconVersion) ?>">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon-32x32.png?v=<?= rawurlencode($iconVersion) ?>" sizes="32x32">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon-16x16.png?v=<?= rawurlencode($iconVersion) ?>" sizes="16x16">
<link rel="apple-touch-icon" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/apple-touch-icon.png?v=<?= rawurlencode($iconVersion) ?>">
<link rel="manifest" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/site.webmanifest?v=<?= rawurlencode($iconVersion) ?>">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — ELTE Cybersecurity Lab</title>
<link rel="icon" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon.svg">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon-32x32.png" sizes="32x32">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon-16x16.png" sizes="16x16">
<link rel="apple-touch-icon" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/apple-touch-icon.png">
<link rel="manifest" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/site.webmanifest">
<meta name="theme-color" content="#009FA3">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/base.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/header.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/site-nav.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/hero.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/index.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/pages.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/footer.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/news-widget.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/responsive.css">
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/print.css" media="print">
<?php if (
    file_exists(__DIR__ . '/pages/under_production.php') &&
    file_exists(__DIR__ . '/assets/css/under_production.css')
): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/under_production.css">
<?php endif; ?>

</head>
<body>
<a class="skip-link" href="<?= htmlspecialchars($skipLink, ENT_QUOTES, 'UTF-8') ?>">Skip to main content</a>
<header class="site-header">
  <div class="container header-inner">
    <div class="brand-row">
      <a class="brand" href="https://cyberseclab.elte.hu/" aria-label="Cybersecurity Lab homepage">
        <?php $logoIdPrefix = 'header-logo'; include __DIR__ . '/assets/logo.php'; unset($logoIdPrefix); ?>
      </a>
    </div>
  </div>
  <nav class="lab-nav" aria-label="Cybersecurity Lab pages">
    <div class="container lab-nav-inner">
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="lab-nav-links" aria-label="Open navigation menu">
        <span class="nav-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        <span>Menu</span>
      </button>
      <div class="lab-nav-links" id="lab-nav-links">
      <?php
      $researchPages = [
        'research' => ['Research', 'research.php'],
        'operations' => ['Operations', 'operations.php'],
        'codebases' => ['Codebases', 'codebases.php'],
        'publications' => ['Publications', 'publications.php'],
      ];
      $explorePages = [
        'projects' => ['Projects', 'projects.php'],
        'tools' => ['Mini Apps', 'tools.php'],
        'gallery' => ['Gallery', 'gallery.php'],
        'partners' => ['Collaborations', 'partners.php'],
      ];
      $primaryPages = [
        'home' => ['Home', 'index.php'],
      ];
      $labPages = [
        'team' => ['Our Team', 'team.php'],
      ];
      $currentResearch = array_key_exists($activePage, $researchPages);
      $currentExplore = array_key_exists($activePage, $explorePages);
      foreach ($primaryPages as $key => [$label, $path]):
        $current = $activePage === $key;
      ?>
        <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
      <a href="<?= htmlspecialchars($base . 'news.php', ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === 'news' ? ' aria-current="page"' : '' ?>>News</a>
      <details class="nav-dropdown<?= $currentResearch ? ' is-current' : '' ?>">
        <summary>Research</summary>
        <div class="nav-dropdown-menu">
          <?php foreach ($researchPages as $key => [$label, $path]): ?>
            <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <details class="nav-dropdown<?= $currentExplore ? ' is-current' : '' ?>">
        <summary>Explore</summary>
        <div class="nav-dropdown-menu">
          <?php foreach ($explorePages as $key => [$label, $path]): ?>
            <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <?php foreach ($labPages as $key => [$label, $path]):
        $current = $activePage === $key;
      ?>
        <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
      </div>
    </div>
  </nav>
</header>

<?php
if (file_exists(__DIR__ . '/pages/under_production.php')) {
    include_once __DIR__ . '/pages/under_production.php';
}
?>
