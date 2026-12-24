<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
require_once __DIR__ . '/bootstrap.php';

header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self' data:; connect-src 'self'; frame-src https://www.youtube-nocookie.com");
/**
 * Shared header and page navigation for the ELTE Cybersecurity Lab.
 *
 * Pages may set before including this file:
 *   $pageTitle, $activePage, $metaDescription,
 *   $canonicalPath (page path plus query, for example "news-item.php?id=x"),
 *   $noIndex (true for error pages).
 */
$siteRoot = dirname(__DIR__);
$base = site_base();
$isHungarian = site_locale() === 'hu';
$pageTitle = $pageTitle ?? site_text('ELTE Cybersecurity Lab', 'ELTE Kiberbiztonsági Laboratórium');
$activePage = $activePage ?? '';
$noIndex = $noIndex ?? false;
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestQuery = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
$skipLink = $requestPath . (is_string($requestQuery) && $requestQuery !== '' ? '?' . $requestQuery : '') . '#main-content';

$pageDescriptions = [
  'home' => ['The ELTE Cybersecurity Lab researches cybersecurity, applied cryptography, privacy, and resilient digital systems.', 'Az ELTE Kiberbiztonsági Laboratórium kiberbiztonsággal, alkalmazott kriptográfiával, adatvédelemmel és ellenálló digitális rendszerekkel foglalkozik.'],
  'news' => ['News, research updates, publications, and events from the ELTE Cybersecurity Lab.', 'Hírek, kutatási eredmények, publikációk és események az ELTE Kiberbiztonsági Laboratóriumából.'],
  'research' => ['Explore cybersecurity research at ELTE, including cryptography, network security, privacy, and trustworthy systems.', 'Kiberbiztonsági kutatás az ELTE-n: kriptográfia, hálózatbiztonság, adatvédelem és megbízható rendszerek.'],
  'projects' => ['Projects from the ELTE Cybersecurity Lab in network security, privacy, distributed systems, and applied cryptography.', 'Az ELTE Kiberbiztonsági Laboratórium projektjei a hálózatbiztonság, az adatvédelem, az elosztott rendszerek és az alkalmazott kriptográfia területén.'],
  'publications' => ['Selected scientific publications from the ELTE Cybersecurity Lab and its research collaborators.', 'Válogatott tudományos publikációk az ELTE Kiberbiztonsági Laboratóriumától és kutatási partnereitől.'],
  'team' => ['Meet the researchers, developers, and students of the ELTE Cybersecurity Lab.', 'Ismerje meg az ELTE Kiberbiztonsági Laboratórium kutatóit, fejlesztőit és hallgatóit.'],
  'partners' => ['Research and industry collaborations of the ELTE Cybersecurity Lab.', 'Az ELTE Kiberbiztonsági Laboratórium kutatási és ipari együttműködései.'],
  'contact' => ['Contact the ELTE Cybersecurity Lab about research, student projects, and collaboration.', 'Vedd fel a kapcsolatot az ELTE Kiberbiztonsági Laboratóriummal kutatással, hallgatói projektekkel vagy együttműködéssel kapcsolatban.'],
  'gallery' => ['Photos of the ELTE Cybersecurity Lab, research spaces, and university community.', 'Fotók az ELTE Kiberbiztonsági Laboratóriumról, a kutatási terekről és az egyetemi közösségről.'],
  'codebases' => ['Open source codebases and software projects maintained by the ELTE Cybersecurity Lab.', 'Az ELTE Kiberbiztonsági Laboratórium nyílt forráskódú kódtárai és szoftverprojektjei.'],
  'operations' => ['How the ELTE Cybersecurity Lab organizes collaborative research and project work.', 'Így szervezi az ELTE Kiberbiztonsági Laboratórium a közös kutatási és projektmunkát.'],
  'registration' => ['How a semester at the ELTE Cybersecurity Lab works, from applying to the final presentation.', 'Így zajlik egy félév az ELTE Kiberbiztonsági Laboratóriumban a jelentkezéstől a záró prezentációig.'],
  'privacy' => ['Privacy notice for visitors to the ELTE Cybersecurity Lab website.', 'Adatvédelmi tájékoztató az ELTE Kiberbiztonsági Laboratórium weboldalának látogatói számára.'],
  'cookies' => ['Cookies used by the ELTE Cybersecurity Lab website and how to change your choice.', 'Az ELTE Kiberbiztonsági Laboratórium weboldalán használt sütik, és hogyan módosíthatod a választásodat.'],
  'tools' => ['Interactive tools and mini applications from the ELTE Cybersecurity Lab.', 'Interaktív eszközök és miniappok az ELTE Kiberbiztonsági Laboratóriumtól.'],
];
$defaultDescription = ['The ELTE Cybersecurity Lab at Eötvös Loránd University.', 'Az Eötvös Loránd Tudományegyetem Kiberbiztonsági Laboratóriuma.'];
$metaDescription = $metaDescription ?? site_text(...($pageDescriptions[$activePage] ?? $defaultDescription));

$pageRoutes = [
  'home' => '', 'news' => 'news.php', 'explore' => 'explore.php', 'research' => 'research.php', 'projects' => 'projects.php',
  'publications' => 'publications.php', 'team' => 'team.php', 'partners' => 'partners.php',
  'contact' => 'contact.php', 'gallery' => 'gallery.php', 'codebases' => 'codebases.php',
  'operations' => 'operations.php', 'registration' => 'registration.php', 'privacy' => 'privacy.php',
  'cookies' => 'cookies.php', 'tools' => 'tools.php',
];
$canonicalPath = $canonicalPath ?? ($pageRoutes[$activePage] ?? '');
$alternateUrls = [
  'en' => public_url('en', $canonicalPath),
  'hu' => public_url('hu', $canonicalPath),
];
$canonicalUrl = $alternateUrls[site_locale()];
$hasHungarianPage = is_file($siteRoot . '/hu/' . (strtok($canonicalPath, '?') ?: 'index.php'));
$socialImage = SITE_ORIGIN . '/assets/icon-favicons/android-chrome-512x512.png';

// Language switch: the same page in the other language, keeping the query (e.g. ?id= on news items).
$switchLocale = $isHungarian ? 'en' : 'hu';
$scriptFile = basename(str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php')));
$switchFile = $switchLocale === 'hu' ? $siteRoot . '/hu/' . $scriptFile : $siteRoot . '/' . $scriptFile;
$showLanguageSwitch = SITE_HUNGARIAN_ENABLED && !$noIndex && is_file($switchFile);
$switchUrl = locale_url($switchLocale, ($scriptFile === 'index.php' ? '' : $scriptFile) . (is_string($requestQuery) && $requestQuery !== '' ? '?' . $requestQuery : ''));

$navPrimary = ['home' => ['Home', 'Kezdőlap', 'index.php'], 'news' => ['News', 'Hírek', 'news.php']];
$navResearch = [
  'explore' => ['Research Explorer', 'Kutatási felfedező', 'explore.php'],
  'research' => ['Research Areas', 'Kutatási területek', 'research.php'],
  'operations' => ['Operations', 'Működés', 'operations.php'],
  'codebases' => ['Codebases', 'Kódtárak', 'codebases.php'],
  'publications' => ['Publications', 'Publikációk', 'publications.php'],
];
$navExplore = [
  'projects' => ['Projects', 'Projektek', 'projects.php'],
  'gallery' => ['Gallery', 'Galéria', 'gallery.php'],
  'partners' => ['Collaborations', 'Együttműködések', 'partners.php'],
  'registration' => ['Registration', 'Jelentkezés', 'registration.php'],
];
if (SITE_MINI_APPS_ENABLED) {
  $navExplore['tools'] = ['Mini Apps', 'Miniappok', 'tools.php'];
}
// Contact is not in the main navigation; it is linked from the footer and the homepage.
$navSecondary = [
  'team' => ['Our Team', 'Csapatunk', 'team.php'],
];
$navLink = static function (string $key, array $item) use ($activePage): string {
  [$english, $hungarian, $path] = $item;
  return '<a href="' . e(page_url($path)) . '"' . ($activePage === $key ? ' aria-current="page"' : '') . '>' . t($english, $hungarian) . '</a>';
};
?><!DOCTYPE html>
<html lang="<?= e(site_locale()) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<base href="<?= e($base) ?>">
<title><?= e($pageTitle) ?> — <?= t('Eötvös Loránd University', 'Eötvös Loránd Tudományegyetem') ?></title>
<meta name="description" content="<?= e($metaDescription) ?>">
<?php if ($noIndex): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php if (SITE_HUNGARIAN_ENABLED && $hasHungarianPage): ?>
<link rel="alternate" hreflang="en" href="<?= e($alternateUrls['en']) ?>">
<link rel="alternate" hreflang="hu" href="<?= e($alternateUrls['hu']) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($alternateUrls['en']) ?>">
<?php endif; ?>
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= t('ELTE Cybersecurity Lab', 'ELTE Kiberbiztonsági Laboratórium') ?>">
<meta property="og:locale" content="<?= $isHungarian ? 'hu_HU' : 'en_US' ?>">
<meta property="og:title" content="<?= e($pageTitle) ?> — <?= t('ELTE Cybersecurity Lab', 'ELTE Kiberbiztonsági Laboratórium') ?>">
<meta property="og:description" content="<?= e($metaDescription) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e($socialImage) ?>">
<meta name="twitter:card" content="summary">
<?php $iconVersion = rawurlencode((string) (@filemtime($siteRoot . '/assets/icon-favicons/favicon.svg') ?: 1)); ?>
<link rel="icon" href="<?= e(asset_url('assets/icon-favicons/favicon.ico')) ?>?v=<?= $iconVersion ?>" sizes="any">
<link rel="icon" type="image/svg+xml" href="<?= e(asset_url('assets/icon-favicons/favicon.svg')) ?>?v=<?= $iconVersion ?>">
<link rel="icon" type="image/png" href="<?= e(asset_url('assets/icon-favicons/favicon-32x32.png')) ?>?v=<?= $iconVersion ?>" sizes="32x32">
<link rel="icon" type="image/png" href="<?= e(asset_url('assets/icon-favicons/favicon-16x16.png')) ?>?v=<?= $iconVersion ?>" sizes="16x16">
<link rel="apple-touch-icon" href="<?= e(asset_url('assets/icon-favicons/apple-touch-icon.png')) ?>?v=<?= $iconVersion ?>">
<link rel="manifest" href="<?= e(asset_url('assets/icon-favicons/site.webmanifest')) ?>?v=<?= $iconVersion ?>">
<meta name="theme-color" content="#009FA3">
<?php
$stylesheetFiles = ['base.css', 'header.css', 'site-nav.css', 'pages.css', 'footer.css', 'news-widget.css', 'responsive.css'];
if ($activePage === 'home') {
  array_splice($stylesheetFiles, 3, 0, ['hero.css', 'index.css']);
}
foreach ($stylesheetFiles as $stylesheetFile): ?>
<link rel="stylesheet" href="<?= e(versioned_asset_url('assets/css/' . $stylesheetFile)) ?>">
<?php endforeach; ?>
<link rel="stylesheet" href="<?= e(versioned_asset_url('assets/css/print.css')) ?>" media="print">
<!-- If You want to add under-production styles uncomment the following lines -->
<!-- /* <?php if (is_file(__DIR__ . '/under-production.php') && is_file($siteRoot . '/assets/css/under_production.css')): ?>
<link rel="stylesheet" href="<?= e(versioned_asset_url('assets/css/under_production.css')) ?>">
<?php endif; ?> */-->
</head>
<body>
<a class="skip-link" href="<?= e($skipLink) ?>"><?= t('Skip to main content', 'Ugrás a fő tartalomra') ?></a>
<?php include __DIR__ . '/cookie-banner.php'; ?>
<header class="site-header">
  <div class="container header-inner">
    <div class="brand-row">
      <a class="brand" href="<?= e(site_text('https://www.elte.hu/en', 'https://www.elte.hu/')) ?>" aria-label="<?= t('Eötvös Loránd University homepage', 'Az Eötvös Loránd Tudományegyetem honlapja') ?>">
        <img src="<?= e(versioned_asset_url('assets/images/logos/elte-ik-cybersecurity-lab.svg')) ?>" alt="" width="300" height="52">
      </a>
    </div>
  </div>
  <nav class="lab-nav" aria-label="<?= t('Cybersecurity Lab pages', 'A Kiberbiztonsági Laboratórium oldalai') ?>">
    <div class="container lab-nav-inner">
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="lab-nav-links" aria-label="<?= t('Open navigation menu', 'Navigációs menü megnyitása') ?>" data-label-open="<?= t('Open navigation menu', 'Navigációs menü megnyitása') ?>" data-label-close="<?= t('Close navigation menu', 'Navigációs menü bezárása') ?>">
        <span class="nav-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        <span><?= t('Menu', 'Menü') ?></span>
      </button>
      <div class="lab-nav-links" id="lab-nav-links">
        <?php foreach ($navPrimary as $key => $item) echo $navLink($key, $item); ?>
        <details class="nav-dropdown<?= array_key_exists($activePage, $navResearch) ? ' is-current' : '' ?>">
          <summary><?= t('Research', 'Kutatás') ?></summary>
          <div class="nav-dropdown-menu">
            <?php foreach ($navResearch as $key => $item) echo $navLink($key, $item); ?>
          </div>
        </details>
        <details class="nav-dropdown<?= array_key_exists($activePage, $navExplore) ? ' is-current' : '' ?>">
          <summary><?= t('Explore', 'Felfedezés') ?></summary>
          <div class="nav-dropdown-menu">
            <?php foreach ($navExplore as $key => $item) echo $navLink($key, $item); ?>
          </div>
        </details>
        <?php foreach ($navSecondary as $key => $item) echo $navLink($key, $item); ?>
        <?php if ($showLanguageSwitch): ?>
          <a class="nav-language" href="<?= e($switchUrl) ?>" lang="<?= $switchLocale ?>" hreflang="<?= $switchLocale ?>"><?= $isHungarian ? 'English' : 'Magyar' ?></a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
</header>
<?php

// The following code is commented out because it is intended for use when the site is under production. If you want to enable the under-production page, you can uncomment these lines.
// if (is_file(__DIR__ . '/under-production.php')) {
//   include_once __DIR__ . '/under-production.php';
// }
?>
