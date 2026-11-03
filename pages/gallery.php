<?php
$pageTitle = 'Gallery';
$activePage = 'gallery';
$pageHeading = 'Lab Gallery';
$pageIntro = 'Scenes from the ELTE campus, the lab, and the people who make the work happen.';
$photos = [
  ['gallery/Outside.jpg', 'ELTE campus exterior', null],
  ['gallery/drone-shot.jpg', 'Aerial view of the campus', null],
  ['gallery/Snow-northbuilding.jpg', 'North building in winter', null],
  ['gallery/snow-walkway.jpg', 'Snow-covered campus walkway', null],
  ['optimized/gallery/team-640.jpg', 'The lab team', [
    ['optimized/gallery/team-640.jpg', '640w'],
    ['optimized/gallery/team-1280.jpg', '1280w'],
  ]],
  ['gallery/uni.jpg', 'University building', null],
  ['optimized/gallery/hallway2.jpg', 'University hallway', null],
  ['gallery/Hallway.jpg', 'Campus corridor', null],
  ['gallery/class-hallway.jpg', 'Classroom hallway', null],
];
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="gallery-grid">
      <?php foreach ($photos as [$imagePath, $caption, $srcset]): ?>
        <?php
        $srcsetValue = $srcset === null
          ? null
          : implode(', ', array_map(
            static fn(array $candidate): string => $base . 'assets/images/' . $candidate[0] . ' ' . $candidate[1],
            $srcset
          ));
        ?>
        <figure class="gallery-photo">
          <img
            src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?>"
            loading="lazy"
            decoding="async"
            <?php if ($srcsetValue !== null): ?>
              srcset="<?= htmlspecialchars($srcsetValue, ENT_QUOTES, 'UTF-8') ?>"
              sizes="(max-width: 760px) calc(100vw - 48px), (max-width: 1000px) calc((100vw - 64px) / 2), 360px"
            <?php endif; ?>
          >
          <figcaption><?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
