<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Our Collaborations', 'Együttműködéseink');
$activePage = 'partners';
$pageHeading = site_text('Our Collaborations', 'Együttműködéseink');
$pageIntro = site_text(
  'We collaborate with leading research and technology institutions to advance cybersecurity research and innovation.',
  'Vezető kutatási és technológiai intézményekkel működünk együtt a kiberbiztonsági kutatás és innováció előmozdításáért.'
);
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content partners-page">
  <div class="container">
    <section class="partners-showcase" aria-label="<?= t('Our research collaborators', 'Kutatási partnereink') ?>">
      <article class="partner-feature">
        <div class="partner-copy-panel">
          <span class="partner-eyebrow"><?= t('Industry Collaborator', 'Ipari partner') ?></span>
          <h2>Nokia</h2>
          <p class="partner-focus"><?= t('Communications security standardization', 'Kommunikációbiztonsági szabványosítás') ?></p>
          <p><?= t(
            'Nokia contributes to the standards that shape modern communications. This standards context is relevant to our research on authentication, network services, and security in beyond-5G systems.',
            'A Nokia részt vesz a modern kommunikációt meghatározó szabványok kidolgozásában. Ez a szabványosítási háttér kapcsolódik a hitelesítéssel, a hálózati szolgáltatásokkal és a B5G-rendszerek biztonságával foglalkozó kutatásainkhoz.'
          ) ?></p>
          <a class="btn btn-primary" href="https://www.nokia.com/standardization/" target="_blank" rel="noopener noreferrer">
            <?= t('Explore Nokia Standardization', 'A Nokia szabványosítási munkája') ?> <span aria-hidden="true">↗</span>
          </a>
        </div>
        <div class="partner-visual partner-visual-nokia">
          <span class="partner-visual-caption" aria-hidden="true"><?= t('Connecting the future', 'A jövő összekapcsolása') ?></span>
          <img src="<?= e(versioned_asset_url('assets/images/logos/nokia.svg')) ?>" alt="<?= t('Nokia logo', 'Nokia logó') ?>" width="360" height="360" loading="lazy" decoding="async">
          <span class="partner-visual-orbit" aria-hidden="true"></span>
        </div>
      </article>
      <article class="partner-feature partner-feature-reverse">
        <div class="partner-copy-panel">
          <span class="partner-eyebrow"><?= t('Research Collaborator', 'Kutatási partner') ?></span>
          <h2>CNRS</h2>
          <p class="partner-focus"><?= t('Scientific research and innovation', 'Tudományos kutatás és innováció') ?></p>
          <p><?= t(
            'France’s National Centre for Scientific Research (CNRS) works across disciplines. Its research-led approach aligns with our aim to connect foundational security questions with practical systems research.',
            'A francia Nemzeti Tudományos Kutatási Központ (CNRS) számos tudományterületen végez kutatást. Kutatásvezérelt szemlélete összhangban van azzal a célunkkal, hogy az alapvető biztonsági kérdéseket gyakorlati rendszerkutatással kapcsoljuk össze.'
          ) ?></p>
          <a class="btn btn-primary" href="https://www.cnrs.fr/en" target="_blank" rel="noopener noreferrer">
            <?= t('Discover CNRS', 'A CNRS bemutatása') ?> <span aria-hidden="true">↗</span>
          </a>
        </div>
        <div class="partner-visual partner-visual-cnrs">
          <span class="partner-visual-caption" aria-hidden="true"><?= t('Advancing knowledge', 'A tudás előmozdítása') ?></span>
          <img src="<?= e(versioned_asset_url('assets/images/logos/cnrs.svg')) ?>" alt="<?= t('CNRS logo', 'CNRS logó') ?>" width="190" height="190" loading="lazy" decoding="async">
          <span class="partner-visual-orbit" aria-hidden="true"></span>
        </div>
      </article>
    </section>
    <div class="partners-contact">
      <p><?= t('Interested in collaborating with the lab?', 'Szeretnél együttműködni a laborral?') ?></p>
      <a href="<?= e(page_url('contact.php')) ?>"><?= t('Get in touch', 'Vedd fel velünk a kapcsolatot') ?> <span aria-hidden="true">→</span></a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
