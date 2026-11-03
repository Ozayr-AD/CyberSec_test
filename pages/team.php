<?php
$pageTitle = 'Team';
$activePage = 'team';
$pageHeading = 'People';
$pageIntro = 'Meet the researchers, developers, and student alumni behind the ELTE Cybersecurity Lab.';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="content-section">
      <h2 class="content-heading">Members</h2>
      <div class="content-grid">

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/alshawki.jpg" alt="Mohammed Alshawki" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://malshawki.github.io/" target="_blank" rel="noopener noreferrer">Dr. Mohammed Alshawki</a></h2><p>Associate Professor · Lab Manager</p><p>Research in applied cryptography, AI-driven security, and 6G network resilience.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/ligeti.png" alt="Péter Ligeti" width="256" height="256" loading="lazy" decoding="async"><div><h2>Dr. Péter Ligeti</h2><p>Associate Professor</p><p>Head of the Department of Computer Algebra; research in combinatorial optimization, cryptography, and secret sharing.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/attila.jpg" alt="Attila Kovács" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://hu.linkedin.com/in/attila-kovacs-226b444" target="_blank" rel="noopener noreferrer">Dr. Attila Kovács</a></h2><p>Professor</p><p>Research in algorithmic number theory, generalized number systems, and software quality.</p></div></article>

        <article class="content-card person-card"><div class="person-initials" aria-hidden="true">MG</div><div><h2><a href="https://hu.linkedin.com/in/m%C3%A1t%C3%A9-gyarmati-ba89719b" target="_blank" rel="noopener noreferrer">Dr. Máté Gyarmati</a></h2><p>Assistant Professor</p><p>Research in combinatorics and secret sharing, including graph-based secret-sharing schemes.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/istvan.jpg" alt="István András Seres" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/seresistvanandras" target="_blank" rel="noopener noreferrer">Dr. István András Seres</a></h2><p>Assistant Professor</p><p>Research in cryptography, privacy-preserving systems, and blockchain security.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/reza.jpg" alt="Reza Fahlavi" width="192" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/rezafehlvi" target="_blank" rel="noopener noreferrer">Reza Fahlavi</a></h2><p>Doctoral Researcher</p><p>Research in cryptography.</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="https://sta.elte.hu/feltoltes/portre_67ae047cc482f.jpg" alt="Dr. Ottó Hanyecz" loading="lazy" decoding="async"><div><h2>Dr. Ottó Hanyecz</h2><p>Junior Research Fellow</p></div></article>

        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/aya.png" alt="Aya Khedda" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/ayakhedda" target="_blank" rel="noopener noreferrer">Dr. Aya Khedda</a></h2><p>Doctoral Researcher</p><p>Research in Computer Algebra.</p></div></article>

      </div>
    </section>
    <section class="content-section">
      <h2 class="content-heading">Developer</h2>
      <div class="content-grid">
        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/saeed.jpg" alt="Saeed Fathallah Khanloo Brise" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/saeedkhanloo" target="_blank" rel="noopener noreferrer">Saeed Fathallah Khanloo Brise</a></h2><p>Frontend Developer &amp; Web Portal Developer</p><p>Built and maintains the lab portal and its project, publication, tool, and team resources.</p></div></article>
        <article class="content-card person-card"><img class="person-photo" src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/optimized/team/uzair.jpg" alt="Muhammad Uzair" width="256" height="256" loading="lazy" decoding="async"><div><h2><a href="https://www.linkedin.com/in/md-uzair-global" target="_blank" rel="noopener noreferrer" >Muhammad Uzair</a></h2><p>Frontend Developer &amp; Web Portal Developer</p><p>Built and maintains the lab portal and its project, publication, tool, and team resources.</p></div></article>
      </div>
    </section>
    <section class="content-section">
      <h2 class="content-heading">Students and alumni</h2>
      <div class="alumni-table-wrap">
        <table class="alumni-table">
          <caption class="visually-hidden">Students and alumni of the ELTE Cybersecurity Lab</caption>
          <thead>
            <tr>
              <th scope="col">No.</th>
              <th scope="col">Name</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>Husnain Ali</td></tr>
            <tr><td>2</td><td>Nigar Hajiyeva</td></tr>
            <tr><td>3</td><td>Tamás Horváth</td></tr>
            <tr><td>4</td><td>Alex Kovács</td></tr>
            <tr><td>5</td><td>Seyed Pedram Mousaviazar</td></tr>
            <tr><td>6</td><td>Tamás Nagy</td></tr>
            <tr><td>7</td><td>Anas Obaid</td></tr>
            <tr><td>8</td><td>Panna Ottó</td></tr>
            <tr><td>9</td><td>Kanan Orujov</td></tr>
            <tr><td>10</td><td>Obada Al Naddaf</td></tr>
            <tr><td>11</td><td>Arun Chittuparambil Polson</td></tr>
            <tr><td>12</td><td>Nour Hmeedan</td></tr>
            <tr><td>13</td><td>Nargiz Aghayeva</td></tr>
            <tr><td>14</td><td>Yehao Zhou</td></tr>
            <tr><td>15</td><td>Yasin Abdullah</td></tr>
            <tr><td>16</td><td>Amina Isazade</td></tr>
            <tr><td>17</td><td>Sanon Isooba</td></tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
