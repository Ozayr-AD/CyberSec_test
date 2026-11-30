<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
/**
 * Mini apps page. Hidden while SITE_MINI_APPS_ENABLED is false (see includes/bootstrap.php):
 * the root tools.php then shows the "not found" page instead, and the nav link is removed.
 * The links below point to the old GitHub Pages site, which currently returns 404;
 * update them when the mini apps are redesigned.
 */
$pageTitle = site_text('Mini Apps', 'Miniappok');
$activePage = 'tools';
$pageHeading = site_text('Mini Apps', 'Miniappok');
$pageIntro = site_text(
  'Explore interactive tools and mini applications built around topics from the lab, including classical cryptography and cybersecurity challenges.',
  'Interaktív eszközök és miniappok a labor témái köré építve, a klasszikus kriptográfiától a kiberbiztonsági kihívásokig.'
);
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <article class="content-card tool-card"><span class="card-label"><?= t('Cryptography', 'Kriptográfia') ?></span><h2>Ancient Cipher</h2><p><?= t('Encrypt and decrypt text with classical ciphers through a hands-on educational workflow.', 'Szövegek titkosítása és visszafejtése klasszikus rejtjelekkel, gyakorlati, oktatási céllal.') ?></p><a class="text-link" href="https://elte-cybersec.github.io/tools/ancient-cipher/" target="_blank" rel="noopener noreferrer"><?= t('Open mini app', 'Miniapp megnyitása') ?> <span aria-hidden="true">↗</span></a></article>
      <article class="content-card tool-card"><span class="card-label"><?= t('Cybersecurity', 'Kiberbiztonság') ?></span><h2>Security Gauntlet</h2><p><?= t('A cyber-themed challenge experience for learning and practicing core security concepts.', 'Kiberbiztonsági kihívássorozat az alapvető biztonsági fogalmak tanulásához és gyakorlásához.') ?></p><a class="text-link" href="https://elte-cybersec.github.io/tools/security-gauntlet/" target="_blank" rel="noopener noreferrer"><?= t('Open mini app', 'Miniapp megnyitása') ?> <span aria-hidden="true">↗</span></a></article>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
