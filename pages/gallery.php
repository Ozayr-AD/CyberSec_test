<?php
$pageTitle = 'Gallery';
$activePage = 'gallery';
$pageHeading = 'Life around the lab';
$pageIntro = 'A visual field note from our campus, research spaces, and the places where ideas take shape.';
$photos = [
  ['gallery/Outside.jpg', 'ELTE campus exterior', 'Campus', 'wide'],
  ['gallery/drone-shot.jpg', 'Aerial view of the campus', 'Campus', 'tall'],
  ['gallery/Snow-northbuilding.jpg', 'North building in winter', 'Seasons', 'standard'],
  ['gallery/snow-walkway.jpg', 'Snow-covered campus walkway', 'Seasons', 'standard'],
  ['gallery/uni.jpg', 'University building', 'Campus', 'wide'],
  ['optimized/gallery/hallway2.jpg', 'University hallway', 'Inside the university', 'standard'],
  ['gallery/Hallway.jpg', 'Campus corridor', 'Inside the university', 'tall'],
  ['gallery/class-hallway.jpg', 'Classroom hallway', 'Inside the university', 'standard'],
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
        <?php foreach ($photos as $index => [$imagePath, $caption, $category, $layout]): ?>
          <?php
          $imageUrl = $base . 'assets/images/' . $imagePath;
          $imageStem = preg_replace('/\.[^.]+$/', '', $imagePath);
          $avifPath = 'assets/images/' . $imageStem . '.avif';
          $webpPath = 'assets/images/' . $imageStem . '.webp';
          ?>
          <figure class="gallery-photo gallery-photo--<?= htmlspecialchars($layout, ENT_QUOTES, 'UTF-8') ?>">
            <div class="gallery-image-wrap">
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
            </div>
            <figcaption>
              <span class="gallery-category"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></span>
              <span class="gallery-caption"><?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?></span>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
