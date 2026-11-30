<?php
if (!defined('SITE')) { http_response_code(404); exit; }
$pageTitle = 'Mini Apps';
$activePage = 'tools';
$pageHeading = 'Mini Apps';
$pageIntro = 'Explore interactive tools and mini applications built around topics from the lab, including classical cryptography and cybersecurity challenges.';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <article class="content-card tool-card"><span class="card-label">Cryptography · Live</span><h2>Ancient Cipher</h2><p>Encrypt and decrypt text with classical ciphers through a hands-on educational workflow.</p><a class="text-link" href="https://elte-cybersec.github.io/tools/ancient-cipher/" target="_blank" rel="noopener noreferrer">Open mini app ↗</a></article>
      <article class="content-card tool-card"><span class="card-label">Cybersecurity · Live</span><h2>Security Gauntlet</h2><p>A cyber-themed challenge experience for learning and practicing core security concepts.</p><a class="text-link" href="https://elte-cybersec.github.io/tools/security-gauntlet/" target="_blank" rel="noopener noreferrer">Open mini app ↗</a></article>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
