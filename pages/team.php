<?php
$pageTitle = 'Our Team';
$activePage = 'team';
$pageHeading = 'Our Team';
$pageIntro = 'Meet the researchers, developers, and student alumni behind the ELTE Cybersecurity Lab.';
$studentsFile = __DIR__ . '/../data/students.json';
$studentsJson = is_file($studentsFile) ? file_get_contents($studentsFile) : false;
$studentsData = is_string($studentsJson) ? json_decode($studentsJson, true) : null;
$students = is_array($studentsData)
  ? array_slice(array_values(array_filter($studentsData, 'is_string')), 0, 25)
  : [];
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="content-section">
      <div class="content-grid">

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/alshawki.jpg" alt="Mohammed Alshawki" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://malshawki.github.io/" target="_blank" rel="noopener noreferrer">Dr. Mohammed Alshawki</a></h2><p>Associate Professor · Lab Manager</p><p>Research in applied cryptography, AI-driven security, and 6G network resilience.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/ligeti.png" alt="Péter Ligeti" width="256" height="256" loading="lazy" decoding="async"><div><h2>Dr. Péter Ligeti</h2><p>Associate Professor</p><p>Head of the Department of Computer Algebra; research in combinatorial optimization, cryptography, and secret sharing.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/attila.jpg" alt="Attila Kovács" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://hu.linkedin.com/in/attila-kovacs-226b444" target="_blank" rel="noopener noreferrer">Dr. Attila Kovács</a></h2><p>Professor</p><p>Research in algorithmic number theory, generalized number systems, and software quality.</p></div></article>

        <article class="content-card person-card"><div class="person-initials" aria-hidden="true">MG</div><div><h2><a href="https://hu.linkedin.com/in/m%C3%A1t%C3%A9-gyarmati-ba89719b" target="_blank" rel="noopener noreferrer">Dr. Máté Gyarmati</a></h2><p>Assistant Professor</p><p>Research in combinatorics and secret sharing, including graph-based secret-sharing schemes.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/istvan.jpg" alt="István András Seres" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/seresistvanandras" target="_blank" rel="noopener noreferrer">Dr. István András Seres</a></h2><p>Associate Professor</p><p>Research in cryptography, privacy-preserving systems, and blockchain security.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/reza.jpg" alt="Reza Fahlavi" width="192" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/rezafehlvi" target="_blank" rel="noopener noreferrer">Reza Fahlavi</a></h2><p>Doctoral Researcher</p><p>Research in Distributed Systems Security.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="https://sta.elte.hu/feltoltes/portre_67ae047cc482f.jpg" alt="Ottó Hanyecz" loading="lazy" decoding="async"><div><h2>Ottó Hanyecz</h2><p>Junior Research Fellow</p><p>Research in quantum information including quantum cryptography, and side-channel security</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/aya.png" alt="Aya Khedda" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/ayakhedda" target="_blank" rel="noopener noreferrer">Aya Khedda</a></h2><p>Doctoral Researcher</p><p>Research in Federated Learning Security and Privacy.</p></div></article>

      </div>
    </section>
    <section class="content-section">
      <h2 class="content-heading">Web Programmer</h2>
      <div class="content-grid">
        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/saeed.jpg" alt="Saeed Fathallah Khanloo Brise" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/saeedkhanloo" target="_blank" rel="noopener noreferrer">Saeed Fathallah Khanloo Brise</a></h2><p>Frontend Developer &amp; Web Portal Developer</p><p>Built and maintains the lab portal and its project, publication, tool, and team resources.</p></div></article>
        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/uzair.jpg" alt="Muhammad Uzair" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/md-uzair-global" target="_blank" rel="noopener noreferrer" >Muhammad Uzair</a></h2><p>Frontend Developer &amp; Web Portal Developer</p><p>Built and maintains the lab portal and its project, publication, tool, and team resources.</p></div></article>
      </div>
    </section>
    <section class="content-section student-alumni" data-student-slider aria-labelledby="student-alumni-title">
      <div class="student-alumni-heading">
        <div class="student-alumni-copy">
          <p class="student-alumni-eyebrow">Our student community</p>
          <h2 class="content-heading" id="student-alumni-title">Students and alumni</h2>
          <p class="student-alumni-description">Meet the students and alumni who have been part of the lab.</p>
        </div>
        <?php if (count($students) > 0): ?>
          <div class="student-slider-controls" data-slider-controls hidden>
            <span class="student-slider-status" data-slider-status aria-live="polite"></span>
            <button class="student-slider-button" type="button" data-slider-previous aria-label="Show previous students" disabled>
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14.5 5-7 7 7 7" /></svg>
            </button>
            <button class="student-slider-button" type="button" data-slider-next aria-label="Show next students">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9.5 5 7 7-7 7" /></svg>
            </button>
          </div>
        <?php endif; ?>
      </div>
      <?php if (count($students) > 0): ?>
        <ul class="alumni-grid student-alumni-track" data-slider-track tabindex="0" aria-label="Student alumni">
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
                <span class="student-alumni-monogram" aria-hidden="true"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="student-alumni-name"><?= htmlspecialchars(trim($student), ENT_QUOTES, 'UTF-8') ?></span>
                <span class="student-alumni-index" aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span>
              </article>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="student-alumni-empty">Student profiles will be added soon.</p>
      <?php endif; ?>
    </section>
  </div>
</main>
<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/js/student-slider.js" defer></script>
<?php include __DIR__ . '/../footer.php'; ?>
