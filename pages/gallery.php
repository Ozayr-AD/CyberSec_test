<?php
$pageTitle = 'Gallery';
$activePage = 'gallery';
$pageHeading = 'Life around the lab';
$pageIntro = 'A visual field note from our campus, research spaces, and the places where ideas take shape.';
$photos = [
  ['gallery/Outside.jpg', 'ELTE campus exterior', 'Campus', 'wide', 'gallery/Outside.jpg'],
  ['gallery/drone-shot.jpg', 'Aerial view of the campus', 'Campus', 'tall', 'gallery/drone-shot.jpg'],
  ['gallery/Snow-northbuilding.jpg', 'North building in winter', 'Seasons', 'standard', 'gallery/Snow-northbuilding.jpg'],
  ['gallery/snow-walkway.jpg', 'Snow-covered campus walkway', 'Seasons', 'standard', 'gallery/snow-walkway.jpg'],
  ['gallery/uni.jpg', 'University building', 'Campus', 'wide', 'gallery/uni.jpg'],
  ['optimized/gallery/hallway2.jpg', 'University hallway', 'Inside the university', 'standard', 'gallery/hallway2.jpg'],
  ['gallery/Hallway.jpg', 'Campus corridor', 'Inside the university', 'tall', 'gallery/Hallway.jpg'],
  ['gallery/class-hallway.jpg', 'Classroom hallway', 'Inside the university', 'standard', 'gallery/class-hallway.jpg'],
  ['gallery/team.jpg', 'ELTE Cybersecurity Lab members meeting around a table', 'People', 'wide', 'gallery/team.jpg'],
];
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="gallery-section" aria-label="Campus and lab photographs">
      <div class="gallery-heading">
        <div>
          <p class="gallery-eyebrow">FIELD NOTES <span aria-hidden="true">/</span> 2024—26</p>
          <h2>Through our lens</h2>
        </div>
        <p class="gallery-count"><strong><?= count($photos) ?></strong> moments <span aria-hidden="true">·</span> ELTE Budapest</p>
      </div>
      <div class="gallery-grid">
        <?php foreach ($photos as $index => [$imagePath, $caption, $category, $layout, $fullImagePath]): ?>
          <?php
          $imageUrl = $base . 'assets/images/' . $imagePath;
          $fullImageUrl = $base . 'assets/images/' . $fullImagePath;
          $imageStem = preg_replace('/\.[^.]+$/', '', $imagePath);
          $avifPath = 'assets/images/' . $imageStem . '.avif';
          $webpPath = 'assets/images/' . $imageStem . '.webp';
          ?>
          <figure class="gallery-photo gallery-photo--<?= htmlspecialchars($layout, ENT_QUOTES, 'UTF-8') ?>">
            <button
              class="gallery-open"
              type="button"
              data-full-src="<?= htmlspecialchars($fullImageUrl, ENT_QUOTES, 'UTF-8') ?>"
              data-caption="<?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?>"
              aria-label="Open full-size image: <?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?>"
            >
              <span class="gallery-image-wrap">
              <picture>
                <?php if (is_file(__DIR__ . '/../' . $avifPath)): ?>
                  <source srcset="<?= htmlspecialchars($base . $avifPath, ENT_QUOTES, 'UTF-8') ?>" type="image/avif">
                <?php endif; ?>
                <?php if (is_file(__DIR__ . '/../' . $webpPath)): ?>
                  <source srcset="<?= htmlspecialchars($base . $webpPath, ENT_QUOTES, 'UTF-8') ?>" type="image/webp">
                <?php endif; ?>
                <img
                  src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?>"
                  loading="lazy"
                  decoding="async"
                  sizes="(max-width: 680px) calc(100vw - 40px), (max-width: 1000px) 50vw, 33vw"
                >
              </picture>
              <span class="gallery-photo-number" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <span class="gallery-hover-caption" aria-hidden="true">
                <span class="gallery-hover-category"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="gallery-hover-title"><?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="gallery-hover-hint">View full size <span>↗</span></span>
              </span>
              </span>
            </button>
          </figure>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>
<dialog class="gallery-lightbox" aria-label="Image viewer">
  <div class="gallery-lightbox-toolbar">
    <p class="gallery-lightbox-caption" aria-live="polite"></p>
    <button class="gallery-lightbox-close" type="button" aria-label="Close image viewer">Close <span aria-hidden="true">×</span></button>
  </div>
  <div class="gallery-lightbox-stage">
    <button class="gallery-lightbox-nav gallery-lightbox-prev" type="button" aria-label="Previous image">‹</button>
    <img class="gallery-lightbox-image" src="" alt="">
    <button class="gallery-lightbox-nav gallery-lightbox-next" type="button" aria-label="Next image">›</button>
  </div>
  <p class="gallery-lightbox-help">Use the arrow keys to browse <span aria-hidden="true">·</span> Esc to close</p>
</dialog>
<script>
  (() => {
    const dialog = document.querySelector('.gallery-lightbox');
    const image = dialog.querySelector('.gallery-lightbox-image');
    const caption = dialog.querySelector('.gallery-lightbox-caption');
    const openers = [...document.querySelectorAll('.gallery-open')];
    let activeIndex = 0;

    const showImage = (index) => {
      activeIndex = (index + openers.length) % openers.length;
      const opener = openers[activeIndex];
      image.src = opener.dataset.fullSrc;
      image.alt = opener.dataset.caption;
      caption.textContent = opener.dataset.caption;
    };

    openers.forEach((opener, index) => opener.addEventListener('click', () => {
      showImage(index);
      dialog.showModal();
      dialog.querySelector('.gallery-lightbox-close').focus();
    }));

    dialog.querySelector('.gallery-lightbox-close').addEventListener('click', () => dialog.close());
    dialog.querySelector('.gallery-lightbox-prev').addEventListener('click', () => showImage(activeIndex - 1));
    dialog.querySelector('.gallery-lightbox-next').addEventListener('click', () => showImage(activeIndex + 1));
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') showImage(activeIndex - 1);
      if (event.key === 'ArrowRight') showImage(activeIndex + 1);
    });
  })();
</script>
<?php include __DIR__ . '/../footer.php'; ?>
