<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
require_once __DIR__ . '/../includes/icons.php';
$pageTitle = site_text('Cybersecurity Lab', 'Kiberbiztonsági Laboratórium');
$activePage = 'home';
$newsItems = news_all();
$researchAreas = research_all();

// Three highlight cards, each from a different news item.
$latestPublication = null;
$latestResearch = null;
$latestProjectNews = null;
foreach ($newsItems as $item) {
  if ($latestPublication === null && $item['category'] === 'publication') $latestPublication = $item;
  if ($latestResearch === null && $item['category'] === 'conference') $latestResearch = $item;
}
foreach ($newsItems as $item) {
  $projectId = (string) ($item['related']['project'] ?? '');
  if ($projectId !== '' && $item !== $latestResearch && project_find($projectId) !== null) {
    $latestProjectNews = $item;
    break;
  }
}
$latestHighlights = [];
if ($latestPublication !== null) {
  $latestHighlights[] = ['type' => site_text('Publication', 'Publikáció'), 'date' => $latestPublication['date'], 'title' => tr($latestPublication['title']), 'href' => news_url($latestPublication), 'link' => site_text('Read the update', 'Tovább a hírhez')];
}
if ($latestResearch !== null) {
  $latestHighlights[] = ['type' => site_text('Research', 'Kutatás'), 'date' => $latestResearch['date'], 'title' => tr($latestResearch['title']), 'href' => news_url($latestResearch), 'link' => site_text('Read the update', 'Tovább a hírhez')];
}
if ($latestProjectNews !== null) {
  $project = project_find((string) $latestProjectNews['related']['project']);
  $latestHighlights[] = ['type' => site_text('Project', 'Projekt'), 'date' => $latestProjectNews['date'], 'title' => tr($project['title']), 'href' => page_url('projects.php#' . $project['id']), 'link' => site_text('Explore the project', 'A projekt bemutatása')];
}
usort($latestHighlights, static fn(array $a, array $b): int => strcmp((string) $b['date'], (string) $a['date']));

include_once __DIR__ . '/../includes/header.php';
?>
<main id="main-content">
  <section class="hero">
    <div class="container hero-layout">
      <div class="hero-copy">
      <span class="eyebrow"><?= t('Faculty of Informatics · Department of Computer Algebra', 'Informatikai Kar · Komputeralgebra Tanszék') ?></span>
      <h1><?= t('Cybersecurity Lab', 'Kiberbiztonsági Laboratórium') ?></h1>
      <p class="tagline"><?= t('Where we study how complex digital systems fail under attack and how they can be made more secure in practice.', 'Azt kutatjuk, hogyan sérülhetnek az összetett digitális rendszerek támadás következtében, és hogyan tehetők biztonságosabbá a gyakorlatban.') ?></p>
      <div class="actions">
        <a class="btn btn-primary" href="<?= e(page_url('research.php')) ?>"><?= t('Explore our research', 'Ismerje meg kutatásainkat') ?></a>
        <a class="btn btn-outline" href="<?= e(page_url('registration.php')) ?>"><?= t('Join a semester project', 'Csatlakozzon egy féléves projekthez') ?></a>
      </div>
      </div>
      <figure class="hero-diagram" aria-labelledby="hero-diagram-caption">
        <div class="hero-diagram-heading">
          <span><?= t('Research model', 'Kutatási modell') ?></span>
          <strong><?= t('From attack analysis to resilient systems', 'A támadáselemzéstől az ellenálló rendszerekig') ?></strong>
        </div>
        <svg viewBox="0 0 640 360" role="img" aria-labelledby="system-diagram-title system-diagram-description">
          <title id="system-diagram-title"><?= t('Conceptual system attack and defense model', 'Egy rendszer támadási és védelmi modellje') ?></title>
          <desc id="system-diagram-description"><?= t('A user request passes through a service API to protected data. An attacker probes the service while security controls are tested and strengthened.', 'A felhasználói kérés egy szolgáltatási API-n keresztül jut el a védett adatokig. Egy támadó teszteli a szolgáltatást, miközben a védelmi mechanizmusokat vizsgáljuk és erősítjük.') ?></desc>
          <defs>
            <marker id="flow-arrow" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto"><path d="M0 0 8 4 0 8Z" fill="#009FA3" /></marker>
            <marker id="attack-arrow" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto"><path d="M0 0 8 4 0 8Z" fill="#b54b55" /></marker>
          </defs>
          <path class="diagram-flow" d="M174 151h63M403 151h63" marker-end="url(#flow-arrow)" />
          <rect class="diagram-defense" x="220" y="78" width="200" height="155" rx="18" />
          <text class="diagram-defense-label" x="240" y="101"><?= t('DEFENSE CONTROLS', 'VÉDELMI RENDSZEREK') ?></text>
          <rect class="diagram-node" x="28" y="120" width="146" height="64" rx="12" />
          <circle class="diagram-node-mark" cx="52" cy="152" r="8" />
          <text class="diagram-node-label" x="70" y="148"><?= t('User', 'Felhasználó') ?></text>
          <text class="diagram-node-sub" x="70" y="166"><?= t('request', 'kérés') ?></text>
          <rect class="diagram-node diagram-node-service" x="249" y="120" width="142" height="64" rx="12" />
          <text class="diagram-node-label" x="270" y="148"><?= t('Service API', 'Szolgáltatás') ?></text>
          <text class="diagram-node-sub" x="270" y="166"><?= t('system boundary', 'rendszerhatár') ?></text>
          <rect class="diagram-node" x="466" y="120" width="146" height="64" rx="12" />
          <path class="diagram-data-mark" d="M490 143c0-5 28-5 28 0v19c0 5-28 5-28 0Zm0 0c0 5 28 5 28 0m-28 9c0 5 28 5 28 0" />
          <text class="diagram-node-label" x="530" y="148"><?= t('Data', 'Adatok') ?></text>
          <text class="diagram-node-sub" x="530" y="166"><?= t('assets', 'védett adatok') ?></text>
          <rect class="diagram-attacker" x="28" y="270" width="146" height="54" rx="12" />
          <text class="diagram-attacker-label" x="50" y="292"><?= t('Attacker', 'Támadó') ?></text>
          <text class="diagram-attacker-sub" x="50" y="309"><?= t('probe · exploit', 'feltérképez · kihasznál') ?></text>
          <path class="diagram-attack" d="M174 296h37c22 0 23-36 38-76" marker-end="url(#attack-arrow)" />
          <text class="diagram-attack-label" x="207" y="281"><?= t('attack path', 'támadási út') ?></text>
          <text class="diagram-caption" x="250" y="213"><?= t('Observe · test · harden', 'Megfigyel · tesztel · megerősít') ?></text>
        </svg>
        <figcaption id="hero-diagram-caption"><?= t('How an attacker probes a service and how defense controls protect its data.', 'Hogyan tesztelhet egy támadó egy szolgáltatást, és hogyan védik a védelmi mechanizmusok az adatait.') ?></figcaption>
      </figure>
    </div>
  </section>

  <section class="news-spotlight" aria-labelledby="news-spotlight-title">
    <div class="container">
      <div class="news-spotlight-heading">
        <h2 id="news-spotlight-title"><?= t('Latest news', 'Legfrissebb hírek') ?></h2>
        <a class="news-spotlight-all" href="<?= e(page_url('news.php')) ?>"><?= t('All news', 'Összes hír') ?> <span aria-hidden="true">→</span></a>
      </div>
      <div class="news-spotlight-grid">
        <article class="updates-card updates-card-news">
          <span class="updates-card-label"><?= t('News', 'Hírek') ?></span>
          <h3><?= t('Recent updates', 'Friss hírek') ?></h3>
          <ol class="news-timeline">
            <?php foreach (array_slice($newsItems, 0, 3) as $item): ?>
              <li>
                <time datetime="<?= e((string) $item['date']) ?>"><?= e(format_month((string) $item['date'])) ?></time>
                <a href="<?= e(news_url($item)) ?>"><?= e(tr($item['title'])) ?></a>
              </li>
            <?php endforeach; ?>
          </ol>
          <a class="updates-card-link" href="<?= e(page_url('news.php')) ?>"><?= t('All news', 'Összes hír') ?> <span aria-hidden="true">→</span></a>
        </article>
        <?php foreach ($latestHighlights as $highlight): ?>
          <article class="updates-card updates-card-highlight">
            <span class="updates-card-label"><?= e($highlight['type']) ?> <span aria-hidden="true">·</span> <time datetime="<?= e((string) $highlight['date']) ?>"><?= e(format_month((string) $highlight['date'])) ?></time></span>
            <h3><?= e($highlight['title']) ?></h3>
            <a class="updates-card-link" href="<?= e($highlight['href']) ?>"><?= e($highlight['link']) ?> <span aria-hidden="true">→</span></a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="research-overview" id="research" aria-labelledby="research-title">
    <div class="container">
      <div class="research-intro">
        <span class="kicker"><?= t('Research', 'Kutatás') ?></span>
        <h2 id="research-title"><?= t('Security research, from theory to practice', 'Biztonsági kutatás az elmélettől a gyakorlatig') ?></h2>
        <p class="lede"><?= t('We connect foundational methods with practical testing across six broad themes.', 'Hat fő témában kapcsoljuk össze az alapvető módszereket a gyakorlati teszteléssel.') ?></p>
      </div>
      <h3 class="research-subheading"><?= t('Core themes', 'Fő témák') ?></h3>
      <div class="research-grid">
        <?php foreach ($researchAreas as $area): ?>
          <article class="research-card research-card-<?= e((string) $area['icon']) ?>">
            <div class="research-card-heading">
              <?= research_icon((string) $area['icon']) ?>
              <h4 class="research-title"><?= e(tr($area['title'])) ?></h4>
            </div>
            <p><?= e(tr($area['short'])) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
      <section class="research-directions" id="research-details" aria-labelledby="research-directions-title">
        <div class="research-directions-heading">
          <h3 id="research-directions-title" class="research-subheading"><?= t('Focused research directions', 'Kiemelt kutatási irányok') ?></h3>
          <p class="research-directions-lede"><?= t('Specific questions connect these themes to protocols, systems, and people.', 'Konkrét kérdések kötik össze ezeket a témákat protokollokkal, rendszerekkel és emberekkel.') ?></p>
        </div>
        <div class="research-direction-list">
          <article class="research-direction"><h4><?= t('Post-Quantum Cryptography', 'Posztkvantum-kriptográfia') ?></h4><p><?= t('Quantum-resistant schemes and their real-world implementation trade-offs.', 'Kvantumbiztos sémák és gyakorlati megvalósításuk kompromisszumai.') ?></p></article>
          <article class="research-direction"><h4><?= t('Zero-Knowledge and Secret Sharing', 'Nulla ismeretű bizonyítások és titokmegosztás') ?></h4><p><?= t('Proving facts and distributing trust without exposing sensitive information.', 'Állítások bizonyítása és a bizalom elosztása érzékeny információk felfedése nélkül.') ?></p></article>
          <article class="research-direction"><h4><?= t('AI-Supported Security', 'MI-támogatott biztonság') ?></h4><p><?= t('Robust machine learning for threat detection and security evaluation.', 'Robusztus gépi tanulás fenyegetésészleléshez és biztonsági értékeléshez.') ?></p></article>
          <article class="research-direction"><h4><?= t('Federated Learning Privacy', 'Adatvédelem a föderált tanulásban') ?></h4><p><?= t('Collaborative model training that protects data and model updates.', 'Közös modelltanítás, amely védi az adatokat és a modellfrissítéseket.') ?></p></article>
          <article class="research-direction"><h4><?= t('Cyber Intelligence and Resilience', 'Kiberfelderítés és ellenálló képesség') ?></h4><p><?= t('Infrastructure hardening and analysis of security threats.', 'Infrastruktúra-megerősítés és biztonsági fenyegetések elemzése.') ?></p></article>
          <article class="research-direction"><h4><?= t('Fraud-Prevention Security', 'Csalásmegelőzés') ?></h4><p><?= t('Applied defenses for financial systems and end users.', 'Alkalmazott védelem pénzügyi rendszerek és végfelhasználók számára.') ?></p></article>
        </div>
        <p class="research-more-link"><a class="text-link" href="<?= e(page_url('research.php')) ?>"><?= t('Explore all research areas', 'Összes kutatási terület') ?> <span aria-hidden="true">→</span></a></p>
      </section>
    </div>
  </section>

  <section class="elte-video-section" aria-labelledby="elte-video-title">
    <div class="container elte-video-layout">
      <div class="elte-video-copy">
        <span class="kicker"><?= t('Study at ELTE', 'Tanulj az ELTE-n') ?></span>
        <h2 id="elte-video-title"><?= t('Build your future in Budapest', 'Építsd a jövődet Budapesten') ?></h2>
        <p><?= t('Discover student life at Eötvös Loránd University, in a city full of culture, energy, and new opportunities.', 'Fedezd fel a hallgatói életet az Eötvös Loránd Tudományegyetemen, egy kultúrával, energiával és új lehetőségekkel teli városban.') ?></p>
        <a class="btn btn-primary" href="<?= e(site_text('https://www.elte.hu/en', 'https://www.elte.hu/')) ?>" target="_blank" rel="noopener noreferrer">
          <?= t('Explore ELTE', 'Fedezd fel az ELTE-t') ?> <span aria-hidden="true">↗</span>
        </a>
      </div>
      <div class="elte-video-frame" data-video-embed data-video-src="https://www.youtube-nocookie.com/embed/qOlEE2SvmhU" data-video-title="<?= t('Study at ELTE in the Vibrant City of Budapest', 'Tanulj az ELTE-n, a pezsgő Budapesten') ?>">
        <div class="video-consent-placeholder" data-video-off>
          <svg class="video-consent-icon" viewBox="0 0 48 48" aria-hidden="true"><rect x="4" y="10" width="40" height="28" rx="8" /><path d="m20 18 10 6-10 6Z" /></svg>
          <p><?= site_text(
            'The video appears here once you allow YouTube cookies. You can change this in <a href="' . e(page_url('cookies.php')) . '" data-cookie-settings>Cookie settings</a>.',
            'A videó akkor jelenik meg itt, ha engedélyezed a YouTube sütiket. Ezt a <a href="' . e(page_url('cookies.php')) . '" data-cookie-settings>sütibeállításokban</a> módosíthatod.'
          ) ?></p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="programs">
    <div class="container">
      <span class="kicker"><?= t('Programs', 'Lehetőségek') ?></span>
      <h2><?= t('Study and research with us', 'Tanulj és kutass velünk') ?></h2>
      <p class="lede"><?= t('From undergraduate projects to doctoral research, the lab welcomes curious students and industry collaborators.', 'Az alapképzési projektektől a doktori kutatásig várjuk a kíváncsi hallgatókat és az ipari partnereket.') ?></p>
      <div class="cards">
        <article class="card"><small><?= t('Students', 'Hallgatók') ?></small><h3><?= t('BSc & MSc projects', 'BSc- és MSc-projektek') ?></h3><p><?= t('Thesis topics in cryptography, anomaly detection, and applied system security, supervised by lab researchers.', 'Szakdolgozati témák kriptográfia, anomáliadetektálás és alkalmazott rendszerbiztonság területén, laborbeli kutatók témavezetésével.') ?></p><a href="<?= e(page_url('registration.php')) ?>"><?= t('How to join', 'Így csatlakozhatsz') ?> <span aria-hidden="true">→</span></a></article>
        <article class="card"><small><?= t('Research', 'Kutatás') ?></small><h3><?= t('PhD & research fellowships', 'PhD és kutatói ösztöndíjak') ?></h3><p><?= t('Research directions include post-quantum cryptography, zero-knowledge protocols, and federated-learning privacy.', 'Kutatási irányaink között szerepel a posztkvantum-kriptográfia, a nulla ismeretű protokollok és a föderált tanulás adatvédelme.') ?></p><a href="<?= e(page_url('contact.php')) ?>"><?= t('Ask about opportunities', 'Érdeklődj a lehetőségekről') ?> <span aria-hidden="true">→</span></a></article>
        <article class="card"><small><?= t('Industry', 'Ipar') ?></small><h3><?= t('Collaborations & training', 'Együttműködés és képzés') ?></h3><p><?= t('Joint research and security workshops for organizations.', 'Közös kutatás és biztonsági workshopok szervezetek számára.') ?></p><a href="<?= e(page_url('contact.php')) ?>"><?= t('Collaborate with us', 'Működj együtt velünk') ?> <span aria-hidden="true">→</span></a></article>
      </div>
    </div>
  </section>

  <section class="apply" id="apply">
    <div class="container">
      <span class="kicker"><?= t('Join us', 'Csatlakozz') ?></span>
      <h2><?= t('Curious about cybersecurity?', 'Érdekel a kiberbiztonság?') ?></h2>
      <p><?= t('Students, researchers, and industry collaborators are welcome to get in touch.', 'Hallgatók, kutatók és ipari partnerek jelentkezését is szívesen fogadjuk.') ?></p>
      <div class="apply-actions">
        <a class="btn btn-primary" href="<?= e(page_url('registration.php')) ?>"><?= t('How to join', 'Így csatlakozhatsz') ?></a>
        <a class="btn btn-outline" href="<?= e(page_url('contact.php')) ?>"><?= t('Contact us', 'Kapcsolat') ?></a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
