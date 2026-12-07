<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
/**
 * Shared "not found" page. Used for hidden pages (tools.php), unknown news items
 * and folder addresses (includes/folder-guard.php). With $errorStatus = 403 it
 * says "Access denied" instead; the folder guard does that when .htaccess is active.
 */
$errorStatus = isset($errorStatus) && $errorStatus === 403 ? 403 : 404;
http_response_code($errorStatus);
$activePage = '';
$noIndex = true;
if ($errorStatus === 403) {
  $pageTitle = site_text('Access denied', 'Hozzáférés megtagadva');
  $pageIntro = site_text('You do not have permission to view this address.', 'Ehhez a címhez nincs hozzáférésed.');
} else {
  $pageTitle = site_text('Page not found', 'Az oldal nem található');
  $pageIntro = site_text('The page you are looking for does not exist or is not available right now.', 'A keresett oldal nem létezik, vagy jelenleg nem érhető el.');
}
$pageHeading = $pageTitle;
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-card not-found-card">
      <h2><?= t('Where to go next', 'Merre tovább?') ?></h2>
      <ul>
        <li><a href="<?= e(page_url('index.php')) ?>"><?= t('Homepage', 'Kezdőlap') ?></a></li>
        <li><a href="<?= e(page_url('news.php')) ?>"><?= t('All news', 'Összes hír') ?></a></li>
        <li><a href="<?= e(page_url('research.php')) ?>"><?= t('Research areas', 'Kutatási területek') ?></a></li>
        <li><a href="<?= e(page_url('contact.php')) ?>"><?= t('Contact', 'Kapcsolat') ?></a></li>
      </ul>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
