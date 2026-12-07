<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Privacy notice', 'Adatvédelmi tájékoztató');
$activePage = 'privacy';
$pageHeading = site_text('Privacy notice', 'Adatvédelmi tájékoztató');
$pageIntro = site_text(
  'What personal data this website processes, why, and what your rights are.',
  'Milyen személyes adatokat kezel ez a weboldal, milyen célból, és milyen jogaid vannak.'
);
$dpoMail = '<a href="mailto:adatvedelem@elte.hu">adatvedelem@elte.hu</a>';
$labMail = e(SITE_LAB_MANAGER_EMAIL);
$settingsLink = static fn(string $label): string => '<a href="' . e(page_url('cookies.php')) . '" data-cookie-settings>' . e($label) . '</a>';
$googleLink = '<a href="' . e(site_text('https://policies.google.com/privacy?hl=en', 'https://policies.google.com/privacy?hl=hu')) . '" target="_blank" rel="noopener noreferrer">' . t('Google’s privacy policy', 'a Google adatvédelmi irányelvei') . '</a>';
$naihLink = '<a href="https://www.naih.hu/" target="_blank" rel="noopener noreferrer">www.naih.hu</a>';

$sections = [
  [
    site_text('Controller', 'Adatkezelő'),
    site_text(
      'The controller is Eötvös Loránd University (ELTE), 1053 Budapest, Egyetem tér 1–3., Hungary. This website is maintained by the ELTE Cybersecurity Lab (Faculty of Informatics, Department of Computer Algebra, 1117 Budapest, Pázmány Péter sétány 1/C). ELTE’s Data Protection Officer can be reached at ' . $dpoMail . ' (<a href="https://adatvedelem.elte.hu/tisztviselo" target="_blank" rel="noopener noreferrer">ELTE DPO</a>).',
      'Az adatkezelő az Eötvös Loránd Tudományegyetem (ELTE), 1053 Budapest, Egyetem tér 1–3. A weboldalt az ELTE Kiberbiztonsági Laboratóriuma üzemelteti (Informatikai Kar, Komputeralgebra Tanszék, 1117 Budapest, Pázmány Péter sétány 1/C). Az ELTE adatvédelmi tisztviselője e-mailben érhető el a ' . $dpoMail . ' címen (<a href="https://adatvedelem.elte.hu/tisztviselo" target="_blank" rel="noopener noreferrer">ELTE adatvédelmi tisztviselő</a>).'
    ),
  ],
  [
    site_text('Visiting the website: access log', 'A weboldal látogatása: hozzáférési napló'),
    site_text(
      'Every time a page of this website is opened, we record in an access log: your IP address, the date and time, the address requested (including attempts to open pages or files that do not exist or are not public), the response code, your browser’s identification string (user agent), and the page you came from (referrer). We use the log only to keep the website secure: to detect and investigate attacks, misuse, and errors. We do not collect MAC addresses; a device’s MAC address is not sent over the internet. Log entries are kept for ' . SITE_LOG_RETENTION_DAYS . ' days and then deleted automatically, unless entries are needed to investigate a specific security incident, in which case they are kept until it is closed. Only the website’s administrators and ELTE’s IT staff can access the log, and it is not shared with others unless the law requires it. ELTE’s web server may also keep its own technical logs under ELTE’s IT rules. Legal basis: the performance of ELTE’s tasks as a public institution, including keeping its IT systems secure (GDPR Article 6(1)(e) and Article 32). If you ask about entries concerning you, include your IP address and the approximate time of your visit. The website uses no analytics, advertising, or tracking tools.',
      'A weboldal minden oldalmegnyitásáról hozzáférési naplót vezetünk, amely rögzíti: az IP-címedet, a dátumot és az időpontot, a kért címet (a nem létező vagy nem nyilvános oldalak és fájlok megnyitására tett kísérleteket is), a válaszkódot, a böngésződ azonosító szövegét (user agent) és azt az oldalt, ahonnan érkeztél (hivatkozó oldal). A naplót kizárólag a weboldal biztonsága érdekében használjuk: támadások, visszaélések és hibák észlelésére és kivizsgálására. MAC-címet nem gyűjtünk; az eszközök MAC-címe nem jut el az interneten keresztül. A naplóbejegyzéseket ' . SITE_LOG_RETENTION_DAYS . ' napig őrizzük, majd automatikusan töröljük, kivéve, ha egy konkrét biztonsági incidens kivizsgálásához szükség van rájuk; ilyenkor az incidens lezárásáig megőrizzük őket. A naplóhoz csak a weboldal adminisztrátorai és az ELTE informatikai munkatársai férnek hozzá, és másnak csak jogszabályi kötelezettség esetén adjuk át. Az ELTE webszervere saját technikai naplókat is vezethet az ELTE informatikai szabályai szerint. Jogalap: az ELTE mint közfeladatot ellátó intézmény feladatainak ellátása, ideértve informatikai rendszerei biztonságának megőrzését (GDPR 6. cikk (1) bekezdés e) pont és 32. cikk). Ha a rád vonatkozó bejegyzésekről érdeklődsz, add meg az IP-címedet és látogatásod hozzávetőleges időpontját. Az oldal nem használ analitikai, hirdetési vagy követő eszközöket.'
    ),
  ],
  [
    site_text('Your cookie choice', 'A sütikkel kapcsolatos választásod'),
    site_text(
      'Your choice in the cookie banner is stored in one essential cookie (elte_consent) for 180 days, so the banner does not appear on every page. The cookie contains only your choice and is not used for anything else.',
      'A sütisávban hozott választásodat egyetlen alapvető sütiben (elte_consent) tároljuk 180 napig, hogy a sáv ne jelenjen meg minden oldalon. A süti csak a választásodat tartalmazza, és másra nem használjuk.'
    ),
  ],
  [
    site_text('YouTube video (optional)', 'YouTube-videó (opcionális)'),
    site_text(
      'If you select “Accept all”, the homepage video is loaded automatically from YouTube (youtube-nocookie.com), operated by Google Ireland Limited. YouTube then receives your IP address and device data, may set its own cookies, and may transfer data outside the EU. Legal basis: your consent (GDPR Article 6(1)(a)). You can withdraw it at any time in ' . $settingsLink('Cookie settings') . '; the video is then removed from the page. See ' . $googleLink . '.',
      'Ha az „Összes elfogadása” lehetőséget választod, a kezdőlapi videó automatikusan betöltődik a YouTube-ról (youtube-nocookie.com), amelyet a Google Ireland Limited üzemeltet. A YouTube ekkor megkapja az IP-címedet és az eszközöd adatait, saját sütiket állíthat be, és az adatok az EU-n kívülre is kerülhetnek. Jogalap: a hozzájárulásod (GDPR 6. cikk (1) bekezdés a) pont). Hozzájárulásodat bármikor visszavonhatod a ' . $settingsLink('Sütibeállításokban') . '; ekkor a videó eltűnik az oldalról. Részletek: ' . $googleLink . '.'
    ),
  ],
  [
    site_text('Contacting the lab', 'Kapcsolatfelvétel a laborral'),
    site_text(
      'If you email the lab, your name, email address, and message are used only to answer you and handle your request, and are kept only as long as that requires.',
      'Ha e-mailt írsz a labornak, a nevedet, az e-mail-címedet és az üzenetedet csak a válaszadáshoz és a kérésed intézéséhez használjuk, és csak addig őrizzük, ameddig ehhez szükséges.'
    ),
  ],
  [
    site_text('People shown on this website', 'Az oldalon szereplő személyek'),
    site_text(
      'The Team page shows the names, roles, and photos of lab members and students. If you appear there and would like something changed or removed, write to the lab manager at ' . $labMail . '.',
      'A Csapatunk oldalon a labor tagjainak és hallgatóinak neve, szerepe és fényképe látható. Ha szerepelsz ott, és szeretnéd, hogy valamit módosítsunk vagy eltávolítsunk, írj a labor vezetőjének: ' . $labMail . '.'
    ),
  ],
  [
    site_text('Your rights', 'Jogaid'),
    site_text(
      'You have the right to access your data, to have it corrected or erased, to restrict or object to its processing, and to withdraw your consent at any time. Contact ELTE’s Data Protection Officer at ' . $dpoMail . '. You can also lodge a complaint with the Hungarian National Authority for Data Protection and Freedom of Information (NAIH, 1055 Budapest, Falk Miksa utca 9–11., ' . $naihLink . ') or go to court.',
      'Jogod van az adataidhoz való hozzáféréshez, azok helyesbítéséhez vagy törléséhez, az adatkezelés korlátozásához, az adatkezelés elleni tiltakozáshoz, valamint a hozzájárulásod bármikori visszavonásához. Ezekkel kapcsolatban az ELTE adatvédelmi tisztviselőjéhez fordulhatsz (' . $dpoMail . '). Panaszt tehetsz a Nemzeti Adatvédelmi és Információszabadság Hatóságnál (NAIH, 1055 Budapest, Falk Miksa utca 9–11., ' . $naihLink . '), vagy bírósághoz fordulhatsz.'
    ),
  ],
];

include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <?php foreach ($sections as [$heading, $text]): ?>
        <article class="content-card">
          <h2><?= e($heading) ?></h2>
          <p><?= $text ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="content-copy content-copy-spaced"><?= t('Last updated: 30 November 2026', 'Utolsó frissítés: 2026. november 30.') ?></p>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
