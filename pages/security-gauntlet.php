<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
// Mini app: security quiz. Rounds come from data/gauntlet.json; assets/js/security-gauntlet.js checks answers.
$rounds = gauntlet_all();
$pageTitle = site_text('Security Gauntlet', 'Biztonsági próbatétel (Security Gauntlet)');
$activePage = 'tools';
$canonicalPath = 'security-gauntlet.php';
$metaDescription = site_text(
  'A cybersecurity challenge: short real-world scenarios, from phishing to post-quantum cryptography, with the reasoning behind each answer.',
  'Kiberbiztonsági kihívás: rövid, valós helyzetek az adathalászattól a posztkvantum-kriptográfiáig, minden válasz indoklásával.'
);
$pageIntro = site_text(
  count($rounds) . ' short scenarios from everyday security, from phishing to post-quantum cryptography. Choose an answer, check it, and read why it is right or wrong.',
  count($rounds) . ' rövid helyzet a mindennapi biztonság világából, az adathalászattól a posztkvantum-kriptográfiáig. Válassz egy választ, ellenőrizd, és olvasd el, miért helyes vagy hibás.'
);
$pageBreadcrumb = [[site_text('Mini Apps', 'Miniappok'), page_url('tools.php')]];
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <noscript><p class="content-card"><?= t('The Security Gauntlet needs JavaScript. Turn it on in your browser to play.', 'A próbatételhez JavaScript szükséges. Kapcsold be a böngésződben a játékhoz.') ?></p></noscript>
    <div class="gauntlet" data-gauntlet data-correct="<?= t('Correct.', 'Helyes.') ?>" data-wrong="<?= t('Not quite.', 'Nem egészen.') ?>" hidden>
      <p class="gauntlet-score" data-score data-template="<?= t('Score: {score} of {total}', 'Pontszám: {score} / {total}') ?>"></p>
      <ol class="gauntlet-rounds">
        <?php foreach ($rounds as $number => $round): ?>
          <li class="content-card gauntlet-round" data-round>
            <span class="card-label"><?= t('Round', 'Kör') ?> <?= $number + 1 ?> / <?= count($rounds) ?> · <?= e(tr($round['topic'])) ?></span>
            <p class="gauntlet-scenario"><?= e(tr($round['scenario'])) ?></p>
            <fieldset>
              <legend><?= e(tr($round['question'])) ?></legend>
              <?php foreach ($round['options'] as $option): ?>
                <label class="gauntlet-option"><input type="radio" name="<?= e((string) $round['id']) ?>"<?= ($option['correct'] ?? false) === true ? ' data-correct' : '' ?>> <span><?= e(tr($option)) ?></span></label>
              <?php endforeach; ?>
            </fieldset>
            <button class="btn btn-primary" type="button" data-check><?= t('Check answer', 'Válasz ellenőrzése') ?></button>
            <div class="gauntlet-feedback" data-feedback tabindex="-1" hidden>
              <p><strong data-verdict></strong> <?= e(tr($round['explanation'])) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
      <div class="gauntlet-result">
        <p role="status" data-result data-template="<?= t('Finished: {score} of {total} correct.', 'Vége: {total} kérdésből {score} helyes.') ?>"></p>
        <a class="text-link" href="<?= e(page_url('security-gauntlet.php')) ?>"><?= t('Start again', 'Újrakezdés') ?> <span aria-hidden="true">↻</span></a>
      </div>
    </div>
  </div>
</main>
<script src="<?= e(versioned_asset_url('assets/js/security-gauntlet.js')) ?>" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
