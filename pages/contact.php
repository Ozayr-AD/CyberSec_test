<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Contact', 'Kapcsolat');
$activePage = 'contact';
$pageHeading = site_text('Contact the Lab', 'Kapcsolat a laborral');
$pageIntro = site_text(
  'Reach out about student projects, research collaboration, or general questions about the ELTE Cybersecurity Lab.',
  'Keress minket hallgatói projektekkel, kutatási együttműködéssel vagy a laborral kapcsolatos általános kérdésekkel.'
);
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <article class="content-card contact-card">
      <span class="card-label"><?= t('Faculty of Informatics · Department of Computer Algebra', 'Informatikai Kar · Komputeralgebra Tanszék') ?></span>
      <h2><?= t('ELTE Cybersecurity Lab', 'ELTE Kiberbiztonsági Laboratórium') ?></h2>
      <p><?= t('Eötvös Loránd University', 'Eötvös Loránd Tudományegyetem') ?><br><?= t('Faculty of Informatics', 'Informatikai Kar') ?><br><?= t('Department of Computer Algebra', 'Komputeralgebra Tanszék') ?></p>
      <p><?= t('H-1117 Budapest, Pázmány Péter sétány 1/C, Hungary', '1117 Budapest, Pázmány Péter sétány 1/C') ?></p>
      <p><?= t('For inquiries, please contact the lab manager:', 'Kérdéseivel forduljon a laborvezetőhöz:') ?> <?= e(SITE_LAB_MANAGER_EMAIL) ?></p>
      <p><?= site_text(
        'Want to join a semester project? See <a href="' . e(page_url('registration.php')) . '">how registration works</a>.',
        'Szeretne csatlakozni egy féléves projekthez? Tekintse meg, <a href="' . e(page_url('registration.php')) . '">hogyan zajlik a jelentkezés</a>.'
      ) ?></p>
      <div class="contact-actions">
        <a class="btn btn-outline" href="https://github.com/elte-cybersec" target="_blank" rel="noopener noreferrer"><?= t('Lab on GitHub', 'A labor a GitHubon') ?> <span aria-hidden="true">↗</span></a>
      </div>
    </article>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
