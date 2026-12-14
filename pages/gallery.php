<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Gallery', 'Galéria');
$activePage = 'gallery';
$pageHeading = site_text('Life around the lab', 'Élet a labor körül');
$pageIntro = site_text(
  'A visual field note from our campus, research spaces, and the places where ideas take shape.',
  'Vizuális jegyzetek a kampuszról, a kutatási terekről és azokról a helyekről, ahol az ötletek formát öltenek.'
);
// Photos are read from data/gallery.json. Each file exists twice:
// assets/images/gallery/thumbs/ (grid, max 800 px) and assets/images/gallery/ (viewer, max 1600 px).
// The grid also uses an .avif copy of the thumbnail when there is one (about half the size).
$photos = gallery_all();
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="gallery-section" aria-label="<?= t('Campus and lab photographs', 'Fotók a kampuszról és a laborról') ?>">
      <div class="gallery-heading">
        <div>
          <p class="gallery-eyebrow"><?= t('FIELD NOTES', 'TEREPJEGYZETEK') ?> <span aria-hidden="true">/</span> 2024–26</p>
          <h2><?= t('Through our lens', 'A mi szemünkkel') ?></h2>
        </div>
        <p class="gallery-count"><strong><?= count($photos) ?></strong> <?= t('moments', 'pillanat') ?> <span aria-hidden="true">·</span> ELTE Budapest</p>
      </div>
      <div class="gallery-grid">
        <?php foreach ($photos as $index => $photo): ?>
          <?php
          $caption = tr($photo['caption']);
          $category = tr($photo['category']);
          $thumbPath = 'gallery/thumbs/' . $photo['file'];
          $avifPath = preg_replace('/\.[^.]+$/', '.avif', $thumbPath);
          [$thumbWidth, $thumbHeight] = image_size($thumbPath, [800, 600]);
          ?>
          <figure class="gallery-photo gallery-photo--<?= e((string) $photo['layout']) ?>">
            <button
              class="gallery-open"
              type="button"
              data-full-src="<?= e(asset_url('assets/images/gallery/' . $photo['file'])) ?>"
              data-caption="<?= e($caption) ?>"
              aria-label="<?= t('Open full-size image:', 'Teljes méretű kép megnyitása:') ?> <?= e($caption) ?>"
            >
              <span class="gallery-image-wrap">
                <picture>
                  <?php if (is_file(__DIR__ . '/../assets/images/' . $avifPath)): // browsers without AVIF support load the JPG ?>
                    <source srcset="<?= e(asset_url('assets/images/' . $avifPath)) ?>" type="image/avif">
                  <?php endif; ?>
                  <img
                    src="<?= e(asset_url('assets/images/' . $thumbPath)) ?>"
                    alt="<?= e($caption) ?>"
                    width="<?= $thumbWidth ?>"
                    height="<?= $thumbHeight ?>"
                    loading="lazy"
                    decoding="async"
                  >
                </picture>
              <span class="gallery-photo-number" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <span class="gallery-hover-caption" aria-hidden="true">
                <span class="gallery-hover-category"><?= e($category) ?></span>
                <span class="gallery-hover-title"><?= e($caption) ?></span>
                <span class="gallery-hover-hint"><?= t('View full size', 'Teljes méret') ?> <span>↗</span></span>
              </span>
              </span>
            </button>
          </figure>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>
<dialog class="gallery-lightbox" aria-label="<?= t('Image viewer', 'Képnézegető') ?>">
  <div class="gallery-lightbox-toolbar">
    <p class="gallery-lightbox-caption" aria-live="polite"></p>
    <button class="gallery-lightbox-close" type="button" aria-label="<?= t('Close image viewer', 'Képnézegető bezárása') ?>"><?= t('Close', 'Bezárás') ?> <span aria-hidden="true">×</span></button>
  </div>
  <div class="gallery-lightbox-stage">
    <button class="gallery-lightbox-nav gallery-lightbox-prev" type="button" aria-label="<?= t('Previous image', 'Előző kép') ?>">‹</button>
    <img class="gallery-lightbox-image" src="" alt="">
    <button class="gallery-lightbox-nav gallery-lightbox-next" type="button" aria-label="<?= t('Next image', 'Következő kép') ?>">›</button>
  </div>
  <p class="gallery-lightbox-help"><?= t('Use the arrow keys to browse', 'Lapozás a nyílbillentyűkkel') ?> <span aria-hidden="true">·</span> <?= t('Esc to close', 'bezárás: Esc') ?></p>
</dialog>
<script src="<?= e(versioned_asset_url('assets/js/gallery.js')) ?>" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
