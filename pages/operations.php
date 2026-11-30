<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Operations', 'Működés');
$activePage = 'operations';
$pageHeading = site_text('How We Work', 'Így dolgozunk');
$pageIntro = site_text(
  'Lab activities are organized as small-group projects, bringing together different skills and perspectives around a shared research goal, experimental platform, or prototype.',
  'A labor munkája kiscsoportos projektekben szerveződik. A projektek eltérő készségekkel és nézőpontokkal rendelkező résztvevőket kapcsolnak össze egy közös kutatási cél, kísérleti platform vagy prototípus köré.'
);
$roles = [
  [['Theory · builds', 'Elmélet · épít'], ['Theorist', 'Teoretikus'], ['Develops the theoretical background, security assumptions, and threat model.', 'Kidolgozza az elméleti hátteret, a biztonsági feltevéseket és a fenyegetési modellt.']],
  [['Practice · builds', 'Gyakorlat · épít'], ['Engineer', 'Mérnök'], ['Implements the system and integrates its components into a working prototype.', 'Megvalósítja a rendszert, és működő prototípussá integrálja az összetevőit.']],
  [['Theory · breaks', 'Elmélet · tör'], ['Attacker', 'Támadó'], ['Designs attacks and adversarial tests to challenge the proposed system.', 'Támadásokat és támadói teszteket tervez a javasolt rendszer próbára tételéhez.']],
  [['Practice · evaluates', 'Gyakorlat · értékel'], ['Evaluator', 'Értékelő'], ['Plans experiments, measures outcomes, and documents the results.', 'Kísérleteket tervez, méri és dokumentálja az eredményeket.']],
];
$principles = [
  [['Supervision', 'Témavezetés'], ['Each team has a professional supervisor who helps shape the research question, plan the work, guide technical and methodological decisions, and give feedback while the team develops its results.', 'Minden csapatnak van egy szakmai témavezetője, aki segít a kutatási kérdés kialakításában és a munka megtervezésében, irányítja a technikai és módszertani döntéseket, és visszajelzést ad, miközben a csapat kidolgozza az eredményeit.']],
  [['Open Source', 'Nyílt forráskód'], ['When possible, projects share reusable code, tools, datasets, and experimental insights so that other researchers and practitioners can build on the work.', 'Ahol lehetséges, a projektek megosztják az újrahasznosítható kódot, eszközöket, adatkészleteket és kísérleti tapasztalatokat, hogy más kutatók és szakemberek is építhessenek rájuk.']],
  [['Teamwork as Training', 'Csapatmunka és szakmai gyakorlás'], ['Members practice coordinating shared tasks, dividing responsibilities, communicating findings, and bringing different contributions together into one research outcome.', 'A tagok gyakorolják a közös feladatok összehangolását, a felelősségmegosztást és az eredmények bemutatását, valamint azt, hogyan alkotnak a különböző hozzájárulások egy egységes kutatási eredményt.']],
];
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="content-section">
      <h2 class="content-heading"><?= t('Project structure', 'Projektszerkezet') ?></h2>
      <p class="content-copy"><?= t('A typical team has 3 to 5 members and works together over a few months. Roles vary with the topic, but teams combine theoretical reasoning, implementation, adversarial testing, and evaluation.', 'Egy tipikus csapat 3–5 tagból áll, és néhány hónapig dolgozik együtt. A szerepek a témától függnek, de a csapatok ötvözik az elméleti érvelést, a megvalósítást, a támadói tesztelést és az értékelést.') ?></p>
      <div class="content-grid">
        <?php foreach ($roles as [$label, $title, $text]): ?>
          <article class="content-card role-card"><span class="card-label"><?= t(...$label) ?></span><h3><?= t(...$title) ?></h3><p><?= t(...$text) ?></p></article>
        <?php endforeach; ?>
      </div>
      <p class="content-copy content-copy-spaced"><?= t('Some projects also include mathematical modelling, data analysis, or privacy-preserving cryptographic design, allowing members to specialize while contributing to a shared result.', 'Egyes projektekben matematikai modellezés, adatelemzés vagy adatvédelmet biztosító kriptográfiai tervezés is szerepel, így a tagok specializálódhatnak, miközben egy közös eredményhez járulnak hozzá.') ?></p>
    </section>
    <section class="content-section">
      <h2 class="content-heading"><?= t('What guides our work', 'Ami a munkánkat vezérli') ?></h2>
      <div class="content-grid">
        <?php foreach ($principles as $index => [$title, $text]): ?>
          <article class="content-card principle-card"><span class="card-label"><?= sprintf('%02d', $index + 1) ?></span><h3><?= t(...$title) ?></h3><p><?= t(...$text) ?></p></article>
        <?php endforeach; ?>
      </div>
      <p class="content-copy content-copy-spaced"><a class="text-link" href="<?= e(page_url('registration.php')) ?>"><?= t('How to join a project', 'Így csatlakozhatsz egy projekthez') ?> <span aria-hidden="true">→</span></a></p>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
