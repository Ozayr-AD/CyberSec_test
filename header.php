<?php
if (!defined('SITE')) { http_response_code(404); exit; }
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self' data:; connect-src 'self'; frame-src https://www.youtube-nocookie.com");
/**
 * Shared header and page navigation for the ELTE Cybersecurity Lab.
 */
$pageTitle = $pageTitle ?? 'ELTE Cybersecurity Lab';
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '/');
$scriptPath = str_replace('//', '/', $scriptPath);
$scriptDirectory = str_replace('\\', '/', dirname($scriptPath));
$scriptDirectory = rtrim($scriptDirectory, '/');
// Page implementations live one level below the public routes. If one is
// requested directly, keep its assets and navigation rooted at the project.
if (basename($scriptDirectory) === 'pages') {
  $scriptDirectory = str_replace('\\', '/', dirname($scriptDirectory));
}
$defaultBase = ($scriptDirectory === '' || $scriptDirectory === '.' || $scriptDirectory === '\\') ? '/' : rtrim($scriptDirectory, '/') . '/';
$iconVersion = (string) (@filemtime(__DIR__ . '/assets/icon-favicons/favicon.svg') ?: 1);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestQuery = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
$skipLink = $requestPath . (is_string($requestQuery) && $requestQuery !== '' ? '?' . $requestQuery : '') . '#main-content';
$base = $base ?? $defaultBase;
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
require_once __DIR__ . '/includes/i18n.php';
$pageDescriptions = [
  'home' => 'The ELTE Cybersecurity Lab researches cybersecurity, applied cryptography, privacy, and resilient digital systems.',
  'news' => 'News, research updates, publications, and events from the ELTE Cybersecurity Lab.',
  'research' => 'Explore cybersecurity research at ELTE, including cryptography, network security, privacy, and trustworthy systems.',
  'projects' => 'Projects from the ELTE Cybersecurity Lab in network security, privacy, distributed systems, and applied cryptography.',
  'publications' => 'Selected scientific publications from the ELTE Cybersecurity Lab and its research collaborators.',
  'team' => 'Meet the researchers, developers, and students of the ELTE Cybersecurity Lab.',
  'partners' => 'Research and industry collaborations of the ELTE Cybersecurity Lab.',
  'contact' => 'Contact the ELTE Cybersecurity Lab about research, student projects, and collaboration.',
  'gallery' => 'Photos of the ELTE Cybersecurity Lab, research spaces, and university community.',
  'codebases' => 'Open source codebases and software projects maintained by the ELTE Cybersecurity Lab.',
  'operations' => 'How the ELTE Cybersecurity Lab organizes collaborative research and project work.',
  'registration' => 'Learn how to join a semester project or research activity at the ELTE Cybersecurity Lab.',
  'privacy' => 'Privacy information for visitors to the ELTE Cybersecurity Lab website.',
  'cookies' => 'Cookie and browser storage information for the ELTE Cybersecurity Lab website.',
];
$metaDescription = $metaDescription ?? ($pageDescriptions[$activePage] ?? 'The ELTE Cybersecurity Lab at Eötvös Loránd University.');
$canonicalRoutes = [
  'home' => '', 'news' => 'news.php', 'research' => 'research.php',
  'projects' => 'projects.php', 'publications' => 'publications.php',
  'team' => 'team.php', 'partners' => 'partners.php', 'contact' => 'contact.php',
  'gallery' => 'gallery.php', 'codebases' => 'codebases.php', 'operations' => 'operations.php',
  'registration' => 'registration.php', 'privacy' => 'privacy.php', 'cookies' => 'cookies.php',
];
$canonicalPath = $canonicalRoutes[$activePage] ?? '';
$canonicalUrl = $canonicalUrl ?? ('https://cyberseclab.elte.hu' . $base . $canonicalPath);
$socialImage = 'https://cyberseclab.elte.hu' . $base . 'assets/icon-favicons/android-chrome-512x512.png';
?><!DOCTYPE html>
<html lang="<?= htmlspecialchars(site_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<base href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — Eötvös Loránd University</title>
<meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="ELTE Cybersecurity Lab">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — ELTE Cybersecurity Lab">
<meta property="og:description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="<?= htmlspecialchars($socialImage, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon.ico?v=<?= rawurlencode($iconVersion) ?>" sizes="any">
<link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon.svg?v=<?= rawurlencode($iconVersion) ?>">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon-32x32.png?v=<?= rawurlencode($iconVersion) ?>" sizes="32x32">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/favicon-16x16.png?v=<?= rawurlencode($iconVersion) ?>" sizes="16x16">
<link rel="apple-touch-icon" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/apple-touch-icon.png?v=<?= rawurlencode($iconVersion) ?>">
<link rel="manifest" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/icon-favicons/site.webmanifest?v=<?= rawurlencode($iconVersion) ?>">
<meta name="theme-color" content="#009FA3">
<?php
$stylesheetFiles = ['base.css', 'header.css', 'site-nav.css', 'pages.css', 'footer.css', 'news-widget.css', 'responsive.css'];
if ($activePage === 'home') {
  array_splice($stylesheetFiles, 3, 0, ['hero.css', 'index.css']);
}
foreach ($stylesheetFiles as $stylesheetFile):
  $stylesheetPath = __DIR__ . '/assets/css/' . $stylesheetFile;
  $stylesheetVersion = (string) (@filemtime($stylesheetPath) ?: 1);
?>
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/<?= rawurlencode($stylesheetFile) ?>?v=<?= rawurlencode($stylesheetVersion) ?>">
<?php endforeach; ?>
<?php $printCssVersion = (string) (@filemtime(__DIR__ . '/assets/css/print.css') ?: 1); ?>
<link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/print.css?v=<?= rawurlencode($printCssVersion) ?>" media="print">
<?php if (
    file_exists(__DIR__ . '/pages/under_production.php') &&
    file_exists(__DIR__ . '/assets/css/under_production.css')
): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/under_production.css?v=<?= rawurlencode((string) (@filemtime(__DIR__ . '/assets/css/under_production.css') ?: 1)) ?>">
<?php endif; ?>

</head>
<body>
<a class="skip-link" href="<?= htmlspecialchars($skipLink, ENT_QUOTES, 'UTF-8') ?>"><?= site_text('Skip to main content', 'Ugrás a fő tartalomra') ?></a>
<header class="site-header">
  <div class="container header-inner">
    <div class="brand-row">
      <a class="brand" href="https://www.elte.hu/" aria-label="Eötvös Loránd University homepage">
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
        'gallery' => ['Gallery', 'gallery.php'],
        'partners' => ['Collaborations', 'partners.php'],
      ];
      $primaryPages = [
        'home' => ['Home', 'index.php'],
      ];
      $labPages = [
        'team' => ['Our Team', 'team.php'],
      ];
      $contactPages = [
        'contact' => ['Contact', 'contact.php'],
      ];
      $currentResearch = array_key_exists($activePage, $researchPages);
      $currentExplore = array_key_exists($activePage, $explorePages);
      foreach ($primaryPages as $key => [$label, $path]):
        $current = $activePage === $key;
      ?>
        <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= htmlspecialchars(site_locale() === 'hu' ? site_nav_hu($key, $label) : $label, ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
      <a href="<?= htmlspecialchars($base . 'news.php', ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === 'news' ? ' aria-current="page"' : '' ?>><?= site_text('News', 'Hírek') ?></a>
      <details class="nav-dropdown<?= $currentResearch ? ' is-current' : '' ?>">
        <summary><?= site_text('Research', 'Kutatás') ?></summary>
        <div class="nav-dropdown-menu">
          <?php foreach ($researchPages as $key => [$label, $path]): ?>
            <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>><?= htmlspecialchars(site_locale() === 'hu' ? site_nav_hu($key, $label) : $label, ENT_QUOTES, 'UTF-8') ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <details class="nav-dropdown<?= $currentExplore ? ' is-current' : '' ?>">
        <summary><?= site_text('Explore', 'Felfedezés') ?></summary>
        <div class="nav-dropdown-menu">
          <?php foreach ($explorePages as $key => [$label, $path]): ?>
            <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>><?= htmlspecialchars(site_locale() === 'hu' ? site_nav_hu($key, $label) : $label, ENT_QUOTES, 'UTF-8') ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <?php foreach ($labPages as $key => [$label, $path]):
        $current = $activePage === $key;
      ?>
        <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= htmlspecialchars(site_locale() === 'hu' ? site_nav_hu($key, $label) : $label, ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
      <?php foreach ($contactPages as $key => [$label, $path]):
        $current = $activePage === $key;
      ?>
        <a href="<?= htmlspecialchars($base . $path, ENT_QUOTES, 'UTF-8') ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
      </div>
    </div>
  </nav>
</header>
<?php
function site_nav_hu(string $key, string $fallback): string {
  return ['home'=>'Kezdőlap','research'=>'Kutatás','operations'=>'Működés','codebases'=>'Kódtárak','publications'=>'Publikációk','projects'=>'Projektek','gallery'=>'Galéria','partners'=>'Együttműködések','team'=>'Csapat'][$key] ?? $fallback;
}
?>

<?php
if (file_exists(__DIR__ . '/pages/under_production.php')) {
    include_once __DIR__ . '/pages/under_production.php';
}
?>
