<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
// Mini app: classical ciphers. The text never leaves the browser; assets/js/cipher.js does the work.
$pageTitle = site_text('Cipher', 'Rejtjelező');
$activePage = 'tools';
$canonicalPath = 'cipher.php';
$metaDescription = site_text(
  'Encrypt and decrypt text with the Caesar, Vigenère and Atbash ciphers, and learn why they are easy to break.',
  'Titkosíts és fejts vissza szövegeket Caesar-, Vigenère- és Atbash-rejtjellel, és tudd meg, miért könnyű feltörni őket.'
);
$pageIntro = site_text(
  'Encrypt and decrypt text with three classical ciphers, then see why none of them protects anything today. Your text stays in your browser.',
  'Titkosíts és fejts vissza szövegeket három klasszikus rejtjellel, és nézd meg, miért nem véd ma már egyik sem semmit. A szöveged a böngésződben marad.'
);
$pageBreadcrumb = [[site_text('Mini Apps', 'Miniappok'), page_url('tools.php')]];
$ciphers = [
  'caesar' => ['Caesar', 'Caesar',
    'Each letter moves a fixed number of places along the alphabet: with a shift of 3, A becomes D. There are only 25 possible shifts, so an attacker simply tries them all.',
    'Minden betű ugyanannyi hellyel tolódik el az ábécében: 3-as eltolásnál az A-ból D lesz. Csak 25 lehetséges eltolás van, így a támadó egyszerűen mindet kipróbálja.'],
  'vigenere' => ['Vigenère', 'Vigenère',
    'The keyword gives each letter a different shift, so the same letter can be encrypted in several ways. Once the keyword length is known, the text splits into Caesar ciphers, and letter frequencies break each one.',
    'A kulcsszó minden betűhöz más eltolást ad, így ugyanaz a betű többféleképpen is titkosítható. Ha kiderül a kulcsszó hossza, a szöveg Caesar-rejtjelekre bomlik, és a betűgyakoriság mindegyiket feltöri.'],
  'atbash' => ['Atbash', 'Atbash',
    'The alphabet is reversed: A becomes Z and B becomes Y. There is no key at all, so encrypting and decrypting are the same step, and anyone who knows the method can read the text.',
    'Az ábécé megfordul: az A-ból Z, a B-ből Y lesz. Kulcs egyáltalán nincs, ezért a titkosítás és a visszafejtés ugyanaz a lépés, és bárki elolvashatja a szöveget, aki ismeri a módszert.'],
];
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <noscript><p class="content-card"><?= t('The cipher tool needs JavaScript. Turn it on in your browser to use it.', 'A rejtjelezőhöz JavaScript szükséges. Kapcsold be a böngésződben a használatához.') ?></p></noscript>
    <form class="content-card tool-form" data-cipher data-empty-key="<?= t('Enter a keyword with at least one letter A–Z.', 'Adj meg legalább egy A–Z betűt tartalmazó kulcsszót.') ?>" autocomplete="off" hidden>
      <div class="tool-settings">
        <fieldset class="tool-choice">
          <legend><?= t('Cipher', 'Rejtjel') ?></legend>
          <?php foreach ($ciphers as $value => [$english, $hungarian]): ?>
            <label><input type="radio" name="cipher" value="<?= $value ?>"<?= $value === 'caesar' ? ' checked' : '' ?>> <?= t($english, $hungarian) ?></label>
          <?php endforeach; ?>
        </fieldset>
        <fieldset class="tool-choice" data-direction>
          <legend><?= t('Direction', 'Irány') ?></legend>
          <label><input type="radio" name="direction" value="1" checked> <?= t('Encrypt', 'Titkosítás') ?></label>
          <label><input type="radio" name="direction" value="-1"> <?= t('Decrypt', 'Visszafejtés') ?></label>
        </fieldset>
        <p class="tool-field" data-key-for="caesar">
          <label for="cipher-shift"><?= t('Shift (1–25)', 'Eltolás (1–25)') ?></label>
          <input id="cipher-shift" name="shift" type="number" min="1" max="25" value="3" inputmode="numeric">
        </p>
        <p class="tool-field" data-key-for="vigenere" hidden>
          <label for="cipher-keyword"><?= t('Keyword', 'Kulcsszó') ?></label>
          <input id="cipher-keyword" name="keyword" type="text" value="LEMON" spellcheck="false" autocapitalize="characters">
        </p>
      </div>
      <p class="tool-field">
        <label for="cipher-input"><?= t('Text', 'Szöveg') ?></label>
        <textarea id="cipher-input" name="text" rows="4" spellcheck="false"><?= t('Attack at dawn', 'Támadás hajnalban') ?></textarea>
      </p>
      <p class="tool-field">
        <label for="cipher-output"><?= t('Result', 'Eredmény') ?></label>
        <textarea id="cipher-output" rows="4" readonly></textarea>
      </p>
      <p class="tool-note"><?= t('Only the letters A–Z change. Accented letters such as á or ő, digits and punctuation stay as they are.', 'Csak az A–Z betűk változnak. Az ékezetes betűk (például á, ő), a számok és az írásjelek változatlanok maradnak.') ?></p>
    </form>
    <section class="content-section" aria-labelledby="cipher-how-title">
      <h2 class="content-heading" id="cipher-how-title"><?= t('How they work, and why they fail', 'Hogyan működnek, és miért nem biztonságosak') ?></h2>
      <div class="content-grid">
        <?php foreach ($ciphers as [$english, $hungarian, $textEnglish, $textHungarian]): ?>
          <article class="content-card">
            <h3><?= t($english, $hungarian) ?></h3>
            <p><?= t($textEnglish, $textHungarian) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>
<script src="<?= e(versioned_asset_url('assets/js/cipher.js')) ?>" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
