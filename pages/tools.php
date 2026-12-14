<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
/**
 * Mini apps page. Hidden while SITE_MINI_APPS_ENABLED is false (see includes/bootstrap.php):
 * the root tools.php then shows the "not found" page instead, and the nav link is removed.
 * Each card links to a mini app page in this site (pages/cipher.php, pages/security-gauntlet.php).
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
      <article class="content-card tool-card"><span class="card-label"><?= t('Cybersecurity', 'Kiberbiztonság') ?></span><h2>Security Gauntlet</h2><p><?= t('Short real-world scenarios, from phishing to post-quantum cryptography. Choose an answer and learn why it is right or wrong.', 'Rövid, valós helyzetek az adathalászattól a posztkvantum-kriptográfiáig. Válassz, és tudd meg, miért helyes vagy hibás a válaszod.') ?></p><a class="text-link" href="<?= e(page_url('security-gauntlet.php')) ?>"><?= t('Open mini app', 'Miniapp megnyitása') ?> <span aria-hidden="true">→</span></a></article>
      <article class="content-card tool-card"><span class="card-label"><?= t('Cryptography', 'Kriptográfia') ?></span><h2><?= t('Cipher', 'Rejtjelező') ?></h2><p><?= t('Encrypt and decrypt text with the Caesar, Vigenère and Atbash ciphers, and see why they are easy to break.', 'Szövegek titkosítása és visszafejtése Caesar-, Vigenère- és Atbash-rejtjellel, és hogy miért könnyű feltörni őket.') ?></p><a class="text-link" href="<?= e(page_url('cipher.php')) ?>"><?= t('Open mini app', 'Miniapp megnyitása') ?> <span aria-hidden="true">→</span></a></article>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
