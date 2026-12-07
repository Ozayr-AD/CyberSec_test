<?php
if (!defined('SITE')) { require __DIR__ . '/../includes/deny.php'; }
$pageTitle = site_text('Our Team', 'Csapatunk');
$activePage = 'team';
$pageHeading = site_text('Our Team', 'Csapatunk');
$pageIntro = site_text(
  'Meet the researchers, developers, and students behind the ELTE Cybersecurity Lab.',
  'Ismerje meg az ELTE Kiberbiztonsági Laboratórium kutatóit, fejlesztőit és hallgatóit.'
);
// People are read from data/team.json and data/students.json through includes/content-data.php.
$researchers = team_members('researchers');
$developers = team_members('developers');
$students = array_slice(students_all(), 0, 25);

$personCard = static function (array $person): string {
  $name = tr($person['name']);
  $photo = (string) ($person['photo'] ?? '');
  if ($photo !== '') {
    [$width, $height] = image_size($photo, [256, 256]);
    $visual = '<img class="person-photo" src="' . e(asset_url('assets/images/' . $photo)) . '" alt="' . e($name) . '" width="' . $width . '" height="' . $height . '" loading="lazy" decoding="async">';
  } else {
    $visual = '<div class="person-initials" aria-hidden="true">' . e((string) ($person['initials'] ?? '')) . '</div>';
  }
  $url = (string) ($person['url'] ?? '');
  $heading = $url !== '' ? '<a href="' . e($url) . '" target="_blank" rel="noopener noreferrer">' . e($name) . '</a>' : e($name);
  return '<article class="content-card person-card">' . $visual . '<div><h3>' . $heading . '</h3><p>' . e(tr($person['role'])) . '</p><p>' . e(tr($person['text'])) . '</p></div></article>';
};

include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="content-section" aria-labelledby="team-researchers-title">
      <h2 class="content-heading" id="team-researchers-title"><?= t('Researchers', 'Kutatók') ?></h2>
      <div class="content-grid">
        <?php foreach ($researchers as $person) echo $personCard($person); ?>
      </div>
    </section>
    <section class="content-section" aria-labelledby="team-developers-title">
      <h2 class="content-heading" id="team-developers-title"><?= t('Web developers', 'Webfejlesztők') ?></h2>
      <div class="content-grid">
        <?php foreach ($developers as $person) echo $personCard($person); ?>
      </div>
    </section>
    <section class="content-section student-alumni" data-student-slider aria-labelledby="student-alumni-title">
      <div class="student-alumni-heading">
        <div class="student-alumni-copy">
          <p class="student-alumni-eyebrow"><?= t('Our student community', 'Hallgatói közösségünk') ?></p>
          <h2 class="content-heading" id="student-alumni-title"><?= t('Student Alumni', 'Volt hallgatóink') ?></h2>
          <p class="student-alumni-description"><?= t('Meet the student alumni who have been part of the lab.', 'Ismerje meg a laborban korábban kutatást végzett volt hallgatóinkat.') ?></p>
        </div>
        <?php if (count($students) > 0): ?>
          <div class="student-slider-controls" data-slider-controls hidden>
            <span class="student-slider-status" data-slider-status data-template="<?= t('{first}–{last} of {total}', '{first}–{last} / {total}') ?>" aria-live="polite"></span>
            <button class="student-slider-button" type="button" data-slider-previous aria-label="<?= t('Show previous students', 'Előző hallgatók') ?>" disabled>
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14.5 5-7 7 7 7" /></svg>
            </button>
            <button class="student-slider-button" type="button" data-slider-next aria-label="<?= t('Show next students', 'Következő hallgatók') ?>">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9.5 5 7 7-7 7" /></svg>
            </button>
          </div>
        <?php endif; ?>
      </div>
      <?php if (count($students) > 0): ?>
        <ul class="alumni-grid student-alumni-track" data-slider-track tabindex="0" aria-label="<?= t('Student Alumni', 'Volt hallgatóink') ?>">
          <?php foreach ($students as $index => $student): ?>
            <?php
              $nameParts = preg_split('/\s+/u', trim($student), -1, PREG_SPLIT_NO_EMPTY) ?: [];
              $initials = '';
              foreach (array_slice($nameParts, 0, 2) as $namePart) {
                if (preg_match('/^./u', $namePart, $initialMatch)) {
                  $initials .= strtoupper($initialMatch[0]);
                }
              }
            ?>
            <li class="student-slide">
              <article class="alumni-card student-alumni-card">
                <span class="student-alumni-monogram" aria-hidden="true"><?= e($initials) ?></span>
                <span class="student-alumni-name"><?= e(trim($student)) ?></span>
                <span class="student-alumni-index" aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span>
              </article>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="student-alumni-empty"><?= t('Student profiles will be added soon.', 'A hallgatói profilok hamarosan felkerülnek.') ?></p>
      <?php endif; ?>
    </section>
  </div>
</main>
<script src="<?= e(versioned_asset_url('assets/js/student-slider.js')) ?>" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
