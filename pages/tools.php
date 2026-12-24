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
    <section class="demo-guide" aria-labelledby="demo-guide-title">
      <p class="card-label"><?= t('Guided learning', 'Vezetett tanulás') ?></p>
      <h2 id="demo-guide-title"><?= t('Choose a challenge and leave with a takeaway', 'Válassz kihívást, és vidd magaddal a tanulságot') ?></h2>
      <p><?= t('The demos run in your browser and need no account. Start with classical ciphers, then test your decisions against real-world security scenarios.', 'A bemutatók a böngésződben futnak, fiók nélkül. Kezdd a klasszikus rejtjelekkel, majd próbáld ki a döntéseidet valós biztonsági helyzetekben.') ?></p>
      <div class="demo-guide-grid">
        <article><span class="card-label"><?= t('Introductory', 'Bevezető') ?></span><h3><?= t('Classical Ciphers', 'Klasszikus rejtjelek') ?></h3><p><?= t('Takeaway: simple substitution patterns are not secure encryption; modern systems need vetted algorithms and strong keys.', 'Tanulság: az egyszerű helyettesítés nem biztonságos titkosítás; a modern rendszerekhez bevizsgált algoritmus és erős kulcs kell.') ?></p></article>
        <article><span class="card-label"><?= t('Beginner to intermediate', 'Kezdőtől középhaladóig') ?></span><h3>Security Gauntlet</h3><p><?= t('Takeaway: recognize the attack signal, choose a defensible response, and explain the security principle behind it.', 'Tanulság: ismerd fel a támadás jelét, válassz indokolható reakciót, és magyarázd el az alapjául szolgáló biztonsági elvet.') ?></p></article>
      </div>
    </section>
    <div class="content-grid">
      <article class="content-card tool-card"><span class="card-label"><?= t('Cybersecurity', 'Kiberbiztonság') ?></span><h2>Security Gauntlet</h2><p><?= t('Short real-world scenarios, from phishing to post-quantum cryptography. Choose an answer and learn why it is right or wrong.', 'Rövid, valós helyzetek az adathalászattól a posztkvantum-kriptográfiáig. Válassz, és tudd meg, miért helyes vagy hibás a válaszod.') ?></p><a class="text-link" href="<?= e(page_url('security-gauntlet.php')) ?>"><?= t('Open mini app', 'Miniapp megnyitása') ?> <span aria-hidden="true">→</span></a></article>
      <article class="content-card tool-card"><span class="card-label"><?= t('Cryptography', 'Kriptográfia') ?></span><h2><?= t('Cipher', 'Rejtjelező') ?></h2><p><?= t('Encrypt and decrypt text with the Caesar, Vigenère and Atbash ciphers, and see why they are easy to break.', 'Szövegek titkosítása és visszafejtése Caesar-, Vigenère- és Atbash-rejtjellel, és hogy miért könnyű feltörni őket.') ?></p><a class="text-link" href="<?= e(page_url('cipher.php')) ?>"><?= t('Open mini app', 'Miniapp megnyitása') ?> <span aria-hidden="true">→</span></a></article>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
