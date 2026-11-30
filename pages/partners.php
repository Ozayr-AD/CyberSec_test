<?php
if (!defined('SITE')) { http_response_code(404); exit; }
$pageTitle = 'Our Collaborations';
$activePage = 'partners';
$pageHeading = 'Our Collaborations';
$pageIntro = 'We collaborate with leading research and technology institutions to advance cybersecurity research and innovation.';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content partners-page">
  <div class="container">
    <section class="partners-showcase" aria-label="Our research collaborators">
      <article class="partner-feature">
        <div class="partner-copy-panel">
          <span class="partner-eyebrow">Industry Collaborator</span>
          <h2>Nokia</h2>
          <p class="partner-focus">Communications security standardization</p>
          <p>Nokia contributes to the standards that shape modern communications. This standards context is relevant to our research on authentication, network services, and security in beyond-5G systems.</p>
          <a class="btn btn-primary" href="https://www.nokia.com/standardization/" target="_blank" rel="noopener noreferrer">
            Explore Nokia Standardization <span aria-hidden="true">↗</span>
          </a>
        </div>
        <div class="partner-visual partner-visual-nokia" role="img" aria-label="Nokia partner">
          <span class="partner-visual-caption">Connecting the future</span>
          <?php include __DIR__ . '/../assets/nokialogo.php'; ?>
          <span class="partner-visual-orbit" aria-hidden="true"></span>
        </div>
      </article>
      <article class="partner-feature partner-feature-reverse">
        <div class="partner-copy-panel">
          <span class="partner-eyebrow">Research Collaborator</span>
          <h2>CNRS</h2>
          <p class="partner-focus">Scientific research and innovation</p>
          <p>France’s National Centre for Scientific Research (CNRS) works across disciplines. Its research-led approach aligns with our aim to connect foundational security questions with practical systems research.</p>
          <a class="btn btn-primary" href="https://www.cnrs.fr/en" target="_blank" rel="noopener noreferrer">
            Discover CNRS <span aria-hidden="true">↗</span>
          </a>
        </div>
        <div class="partner-visual partner-visual-cnrs" role="img" aria-label="CNRS partner">
          <span class="partner-visual-caption">Advancing knowledge</span>
          <?php include __DIR__ . '/../assets/cnrslogo.php'; ?>
          <span class="partner-visual-orbit" aria-hidden="true"></span>
        </div>
      </article>
    </section>
    <div class="partners-contact">
      <p>Interested in collaborating with the lab?</p>
      <a href="contact.php">Get in touch <span aria-hidden="true">→</span></a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
