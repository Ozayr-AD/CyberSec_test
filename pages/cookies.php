<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Cookie policy', 'Süti tájékoztató');
$activePage = 'cookies';
$pageHeading = site_text('Cookie policy', 'Süti tájékoztató');
$pageIntro = site_text(
  'This website uses one essential cookie. YouTube cookies are used only if you accept them.',
  'A weboldal egyetlen alapvető sütit használ. A YouTube sütijei csak akkor kerülnek a böngészőbe, ha Ön ehhez hozzájárul.'
);
$googleCookies = '<a href="' . e(site_text('https://policies.google.com/technologies/cookies?hl=en', 'https://policies.google.com/technologies/cookies?hl=hu')) . '" target="_blank" rel="noopener noreferrer">' . t('How Google uses cookies', 'Hogyan használja a Google a sütiket') . '</a>';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <article class="content-card">
        <span class="card-label"><?= t('Essential · this website', 'Alapvető · ez a weboldal') ?></span>
        <h2>elte_consent</h2>
        <p><?= t(
          'Stores your choice from the cookie banner (“essential” or “youtube”), so you are not asked on every page. Expires after 180 days. It contains no other information.',
          'A sütisávban hozott választást tárolja („essential” vagy „youtube”), így a sáv nem jelenik meg minden oldalon. 180 nap elteltével lejár. Más adatot nem tartalmaz.'
        ) ?></p>
      </article>
      <article class="content-card">
        <span class="card-label"><?= t('Optional · third party', 'Opcionális · harmadik fél') ?></span>
        <h2><?= t('YouTube (Google)', 'YouTube (Google)') ?></h2>
        <p><?= t(
          'Used only after you select “Accept all”. The homepage video then loads from youtube-nocookie.com: YouTube receives your IP address and device data and may store cookies or similar data in your browser. Google decides how long they are kept.',
          'Csak az „Összes elfogadása” választása után. Ekkor a kezdőlapi videó a youtube-nocookie.com oldalról töltődik be: a YouTube megkapja az IP-címedet és az eszközöd adatait, és sütiket vagy hasonló adatokat tárolhat a böngésződben. Ezek megőrzési idejéről a Google dönt.'
        ) ?></p>
        <p><?= $googleCookies ?> <span aria-hidden="true">↗</span></p>
      </article>
      <article class="content-card">
        <span class="card-label"><?= t('Not used', 'Nem használjuk') ?></span>
        <h2><?= t('Analytics and advertising', 'Analitika és hirdetések') ?></h2>
        <p><?= t(
          'This website does not use analytics, advertising, or social media tracking cookies.',
          'Az oldal nem használ analitikai, hirdetési vagy közösségimédia-követő sütiket.'
        ) ?></p>
      </article>
      <article class="content-card">
        <span class="card-label"><?= t('Your choice', 'A választásod') ?></span>
        <h2><?= t('Change or withdraw consent', 'Hozzájárulás módosítása vagy visszavonása') ?></h2>
        <p><?= site_text(
          'You can change your choice at any time in <a href="' . e(page_url('cookies.php')) . '" data-cookie-settings>Cookie settings</a>. If you withdraw consent, the video is removed from the page. Cookies that YouTube has already set can be deleted in your browser settings.',
          'Választásodat bármikor módosíthatod a <a href="' . e(page_url('cookies.php')) . '" data-cookie-settings>Sütibeállításokban</a>. Ha visszavonod a hozzájárulásodat, a videó eltűnik az oldalról. A YouTube által már beállított sütiket a böngésződ beállításaiban törölheted.'
        ) ?></p>
      </article>
    </div>
    <p class="content-copy content-copy-spaced"><?= site_text(
      'More about how your data is handled: <a class="text-link" href="' . e(page_url('privacy.php')) . '">Privacy notice</a>.',
      'Az adatkezelésről bővebben: <a class="text-link" href="' . e(page_url('privacy.php')) . '">Adatvédelmi tájékoztató</a>.'
    ) ?></p>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
