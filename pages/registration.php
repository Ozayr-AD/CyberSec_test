<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Registration', 'Jelentkezés');
$activePage = 'registration';
$pageHeading = site_text('Registration', 'Jelentkezés');
$pageIntro = site_text(
  'Join a semester project at the lab. This is how a semester works, from your first message to the final presentation.',
  'Csatlakozz a labor egy féléves projektjéhez! Így zajlik egy félév az első megkereséstől a záró prezentációig.'
);
$labManagerEmail = SITE_LAB_MANAGER_EMAIL; // plain text with [at], never a mailto: link
$semester = semester_info();
$today = date('Y-m-d');
$nextDateIndex = null;
foreach ($semester['dates'] as $index => $row) {
  if ((string) $row['date'] >= $today) { $nextDateIndex = $index; break; }
}

$phases = [
  [
    'when' => ['Before the semester', 'A félév előtt'],
    'title' => ['Apply', 'Jelentkezés'],
    'text' => ['Write to the lab manager (' . $labManagerEmail . ') about your studies, your interests, and the kind of work you are looking for: a thesis, a project course, or research. You will get the open topics and the next steps for enrolment.', 'Írj a labor vezetőjének (' . $labManagerEmail . ') a tanulmányaidról, az érdeklődési körödről és arról, milyen munkát keresel: szakdolgozatot, projektkurzust vagy kutatást. Válaszként megkapod a nyitott témákat és a beiratkozás következő lépéseit.'],
    'outcome' => ['A short introduction email', 'Rövid bemutatkozó e-mail'],
    'link' => null,
  ],
  [
    'when' => ['Start of the semester', 'A félév eleje'],
    'title' => ['Choose a topic and form a team', 'Témaválasztás és csapatalakítás'],
    'text' => ['You rank the topics that interest you. Small teams are formed around shared goals, and each team meets its supervisor to agree on the task, the milestones, and who takes which role.', 'Rangsorolod a téged érdeklő témákat. Közös célok köré kis csapatok alakulnak, és minden csapat egyeztet a témavezetőjével a feladatról, a mérföldkövekről és a szerepek elosztásáról.'],
    'outcome' => ['An agreed topic and semester plan', 'Elfogadott téma és féléves terv'],
    'link' => [page_url('operations.php'), 'See the team roles', 'A csapatszerepek'],
  ],
  [
    'when' => ['During the semester', 'A félév során'],
    'title' => ['Work and meet regularly', 'Rendszeres munka és konzultáció'],
    'text' => ['Teams meet their supervisor regularly to discuss progress, solve problems, and review results. Between meetings you work independently and together with your teammates.', 'A csapatok rendszeresen egyeztetnek a témavezetőjükkel a haladásról, a felmerülő problémákról és az eredményekről. A találkozók között önállóan és a csapattársaiddal együtt dolgozol.'],
    'outcome' => ['Steady progress with regular feedback', 'Folyamatos haladás rendszeres visszajelzéssel'],
    'link' => null,
  ],
  [
    'when' => ['End of the semester', 'A félév vége'],
    'title' => ['Present your results', 'Az eredmények bemutatása'],
    'text' => ['Each team presents its results and hands in a short technical summary. Strong results can continue as a thesis, a publication, or an open-source release.', 'Minden csapat bemutatja az eredményeit, és rövid technikai összefoglalót ad le. A kiemelkedő eredmények szakdolgozatként, publikációként vagy nyílt forráskódú kiadásként folytatódhatnak.'],
    'outcome' => ['A presentation and a technical summary', 'Prezentáció és technikai összefoglaló'],
    'link' => [page_url('codebases.php'), 'See earlier project code', 'Korábbi projektek kódja'],
  ],
];

$faq = [
  [
    ['How big are the teams?', 'Mekkorák a csapatok?'],
    ['A typical team has 3 to 5 members who work together over a few months.', 'Egy tipikus csapat 3–5 tagból áll, akik néhány hónapig dolgoznak együtt.'],
  ],
  [
    ['Who supervises the work?', 'Ki vezeti a munkát?'],
    ['Each team has a supervisor from the lab who helps shape the research question, plan the work, and give feedback on the results.', 'Minden csapatnak van egy témavezetője a laborból, aki segít a kutatási kérdés kialakításában, a munka megtervezésében, és visszajelzést ad az eredményekre.'],
  ],
  [
    ['Do I need security experience?', 'Kell biztonsági tapasztalat?'],
    ['Teams combine different skills: theory, implementation, attack testing, and evaluation. Tell us what you already know, and we will discuss which role suits you.', 'A csapatokban különböző készségek találkoznak: elmélet, megvalósítás, támadói tesztelés és értékelés. Írd meg, mit tudsz már, és megbeszéljük, melyik szerep illik hozzád.'],
  ],
  [
    ['Can I get credits or write my thesis here?', 'Kaphatok kreditet, vagy írhatom itt a szakdolgozatomat?'],
    ['This depends on your study programme. Contact the lab manager to find the option that fits your studies.', 'Ez a képzésedtől függ. Keresd a labor vezetőjét, hogy megtaláljátok a tanulmányaidhoz illő lehetőséget.'],
  ],
];

include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content registration-page">
  <div class="container">
    <div class="stats-row registration-audience" aria-label="<?= t('Who can join', 'Kik csatlakozhatnak') ?>">
      <div class="stat-chip"><strong><?= t('BSc & MSc', 'BSc és MSc') ?></strong><?= t('Thesis and project work', 'Szakdolgozat és projektmunka') ?></div>
      <div class="stat-chip"><strong>PhD</strong><?= t('Research collaboration', 'Kutatási együttműködés') ?></div>
      <div class="stat-chip"><strong>3–5</strong><?= t('Members in a typical team', 'tag egy tipikus csapatban') ?></div>
    </div>

    <section class="content-section" aria-labelledby="semester-flow-title">
      <h2 class="content-heading registration-heading" id="semester-flow-title"><?= t('How a semester works', 'Így zajlik egy félév') ?></h2>
      <ol class="registration-timeline">
        <?php foreach ($phases as $index => $phase): ?>
          <li class="registration-step">
            <span class="registration-number" aria-hidden="true"><?= $index + 1 ?></span>
            <article class="content-card">
              <span class="registration-phase-when"><?= t(...$phase['when']) ?></span>
              <h3><?= t(...$phase['title']) ?></h3>
              <p><?= t(...$phase['text']) ?></p>
              <p class="registration-outcome"><strong><?= t('Outcome:', 'Eredmény:') ?></strong> <?= t(...$phase['outcome']) ?></p>
              <?php if ($phase['link'] !== null): ?>
                <a class="text-link" href="<?= e($phase['link'][0]) ?>"><?= t($phase['link'][1], $phase['link'][2]) ?> <span aria-hidden="true">→</span></a>
              <?php endif; ?>
            </article>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>

    <section class="content-section registration-section" aria-labelledby="semester-dates-title">
      <h2 class="content-heading registration-heading" id="semester-dates-title"><?= t('Important dates', 'Fontos dátumok') ?><?php if ($semester['name'] !== ''): ?> <span class="registration-semester-name">· <?= e($semester['name']) ?></span><?php endif; ?></h2>
      <?php if ($semester['dates'] === []): ?>
        <p class="content-card semester-dates-empty"><?= site_text(
          'Dates for the next semester will be announced here. Until then, contact the lab manager at ' . e($labManagerEmail) . ' if you would like to join.',
          'A következő félév dátumait itt tesszük közzé. Addig is, ha csatlakoznál, írj a labor vezetőjének: ' . e($labManagerEmail) . '.'
        ) ?></p>
      <?php else: ?>
        <ol class="semester-dates">
          <?php foreach ($semester['dates'] as $index => $row): ?>
            <?php $state = $index === $nextDateIndex ? 'is-next' : ((string) $row['date'] < $today ? 'is-past' : 'is-upcoming'); ?>
            <li class="semester-date <?= $state ?>">
              <time datetime="<?= e((string) $row['date']) ?>"><?= e(format_day((string) $row['date'])) ?></time>
              <span class="semester-date-label"><?= e(tr($row['label'] ?? '')) ?></span>
              <?php if ($state === 'is-next'): ?><span class="semester-date-badge"><?= t('Next', 'Következő') ?></span><?php endif; ?>
              <?php if ($state === 'is-past'): ?><span class="semester-date-badge semester-date-badge-past"><?= t('Done', 'Lezárult') ?></span><?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </section>

    <section class="content-section registration-section" aria-labelledby="registration-faq-title">
      <h2 class="content-heading registration-heading" id="registration-faq-title"><?= t('Frequently asked questions', 'Gyakori kérdések') ?></h2>
      <div class="registration-faq">
        <?php foreach ($faq as [$question, $answer]): ?>
          <details>
            <summary><?= t(...$question) ?></summary>
            <p><?= t(...$answer) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="registration-cta" aria-labelledby="registration-cta-title">
      <div>
        <h2 id="registration-cta-title"><?= t('Ready to join?', 'Csatlakoznál?') ?></h2>
        <p><?= t('Send a short introduction to the lab manager. We will reply with open topics and the next steps.', 'Küldj egy rövid bemutatkozást a labor vezetőjének. Válaszként megkapod a nyitott témákat és a következő lépéseket.') ?></p>
        <p class="registration-cta-email"><?= e($labManagerEmail) ?></p>
      </div>
      <div class="registration-cta-actions">
        <a class="btn btn-outline" href="<?= e(page_url('team.php')) ?>"><?= t('Meet the team', 'Ismerd meg a csapatot') ?></a>
      </div>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
