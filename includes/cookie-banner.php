<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
/**
 * Cookie consent bar. Hidden until assets/js/privacy.js shows it: on the first
 * visit, or when a "Cookie settings" link ([data-cookie-settings]) is used.
 * Both choices have the same visual weight, as EU guidance requires.
 */
?>
<section class="cookie-banner" data-cookie-banner aria-labelledby="cookie-banner-title" hidden>
  <div class="container cookie-banner-inner">
    <div class="cookie-banner-text">
      <h2 class="cookie-banner-title" id="cookie-banner-title" tabindex="-1" data-cookie-banner-title><?= t('Cookie settings', 'Sütibeállítások') ?></h2>
      <p>
        <?= t(
          'This site uses one essential cookie, which stores this choice. The homepage video is provided by YouTube (Google): if you accept, it loads automatically, YouTube receives your IP address and may set its own cookies.',
          'Az oldal egyetlen alapvető sütit használ, amely ezt a választást tárolja. A kezdőlapi videót a YouTube (Google) szolgáltatja: ha elfogadod, automatikusan betöltődik, a YouTube megkapja az IP-címedet, és saját sütiket is beállíthat.'
        ) ?>
        <a href="<?= e(page_url('cookies.php')) ?>"><?= t('Cookie policy', 'Süti tájékoztató') ?></a>
      </p>
    </div>
    <div class="cookie-banner-actions">
      <button class="cookie-button" type="button" data-consent="essential" aria-pressed="false"><?= t('Essential only', 'Csak alapvető') ?></button>
      <button class="cookie-button" type="button" data-consent="youtube" aria-pressed="false"><?= t('Accept all', 'Összes elfogadása') ?></button>
    </div>
  </div>
</section>
