<?php
if (!defined('SITE')) { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../includes/i18n.php';
$pageTitle = site_text('Cookie policy', 'Süti tájékoztató'); $activePage = 'cookies';
$pageHeading = site_text('Cookie and storage policy', 'Süti- és tárolási tájékoztató');
$pageIntro = site_text('A clear summary of browser storage and optional third-party media used by this website.', 'Összefoglaló a weboldal böngészőtárolási és opcionális külső médiahasználatáról.');
include __DIR__ . '/../header.php'; include __DIR__ . '/../includes/page-intro.php';
?>
<?php if (false): ?><main class="page-content"><div class="container"><div class="content-grid">
<article class="content-card"><span class="card-label"><?= site_text('Essential', 'Alapvető') ?></span><h2>PHP session</h2><p><?= site_text('The admin area uses a server session cookie after sign-in for authentication and CSRF protection. It is not used for advertising or analytics.', 'A rendszergazdai felület bejelentkezés után szerveroldali munkamenet-sütit használ az azonosításhoz és a CSRF-védelemhez. Nem szolgál hirdetési vagy analitikai célokat.') ?></p></article>
<article class="content-card"><span class="card-label"><?= site_text('Preference', 'Beállítás') ?></span><h2>elte-cookie-notice</h2><p><?= site_text('Local storage remembers whether you dismissed this notice. It contains only “dismissed” and can be cleared in browser settings.', 'A helyi tároló megjegyzi, hogy bezárta-e ezt a tájékoztatót. Csak a „dismissed” értéket tartalmazza, és a böngésző beállításaiban törölhető.') ?></p></article>
<article class="content-card"><span class="card-label"><?= site_text('Optional', 'Opcionális') ?></span><h2>YouTube video</h2><p><?= site_text('The embedded video stays blocked until you activate its load button. Loading it contacts YouTube. The site does not intentionally set other analytics or advertising cookies.', 'A videó a betöltés gomb megnyomásáig blokkolva marad. Betöltése kapcsolatot létesít a YouTube-bal. Az oldal nem állít be más analitikai vagy hirdetési sütiket.') ?></p></article>
</div></div></main><?php include __DIR__ . '/../footer.php'; endif; ?>
<main class="page-content"><div class="container content-grid">
  <article class="content-card"><span class="card-label">Current behavior</span><h2>Cookies</h2><p>This website does not set cookies for analytics, advertising, login sessions, or saved preferences.</p></article>
  <article class="content-card"><span class="card-label">Current behavior</span><h2>Browser storage</h2><p>This website does not currently store consent choices or other preferences in local storage or session storage.</p></article>
  <article class="content-card"><span class="card-label">Optional media</span><h2>YouTube video</h2><p>The homepage video is not requested until you select “Load YouTube video.” Loading the player may send your IP address and device information to YouTube. Select “Remove YouTube video” to stop playback and unload the player; previous requests cannot be undone.</p></article>
</div></main><?php include __DIR__ . '/../footer.php'; ?>
