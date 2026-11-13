<?php
$pageTitle = 'Our Team';
$activePage = 'team';
$pageHeading = 'Our Team';
$pageIntro = 'Meet the researchers, developers, and student alumni behind the ELTE Cybersecurity Lab.';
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
    <section class="content-section">
      <h2 class="content-heading">Students Alumni</h2>
      <ul class="alumni-grid">
        <li class="alumni-card">Husnain Ali</li>
        <li class="alumni-card">Nigar Hajiyeva</li>
        <li class="alumni-card">Tamás Horváth</li>
        <li class="alumni-card">Alex Kovács</li>
        <li class="alumni-card">Seyed Pedram Mousaviazar</li>
        <li class="alumni-card">Tamás Nagy</li>
        <li class="alumni-card">Anas Obaid</li>
        <li class="alumni-card">Panna Ottó</li>
        <li class="alumni-card">Kanan Orujov</li>
        <li class="alumni-card">Obada Al Naddaf</li>
        <li class="alumni-card">Arun Chittuparambil Polson</li>
        <li class="alumni-card">Nour Hmeedan</li>
        <li class="alumni-card">Nargiz Aghayeva</li>
        <li class="alumni-card">Yehao Zhou</li>
        <li class="alumni-card">Yasin Abdullah</li>
        <li class="alumni-card">Amina Isazade</li>
        <li class="alumni-card">Sanon Isooba</li>
      </ul>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
