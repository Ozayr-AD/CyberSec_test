<?php
if (!defined('SITE')) { http_response_code(404); exit; }
$pageTitle = 'Operations';
$activePage = 'operations';
$pageHeading = 'How We Work';
$pageIntro = 'Lab activities are organized as small-group projects, bringing together different skills and perspectives around a shared research goal, experimental platform, or prototype.';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <section class="content-section">
      <h2 class="content-heading">Project structure</h2>
      <p class="content-copy">A typical team has 3 to 5 members and works together over a few months. Roles vary with the topic, but teams combine theoretical reasoning, implementation, adversarial testing, and evaluation.</p>
      <div class="content-grid">
        <article class="content-card role-card"><span class="card-label">Theory · builds</span><h3>Theorist</h3><p>Develops the theoretical background, security assumptions, and threat model.</p></article>
        <article class="content-card role-card"><span class="card-label">Practice · builds</span><h3>Engineer</h3><p>Implements the system and integrates its components into a working prototype.</p></article>
        <article class="content-card role-card"><span class="card-label">Theory · breaks</span><h3>Attacker</h3><p>Designs attacks and adversarial tests to challenge the proposed system.</p></article>
        <article class="content-card role-card"><span class="card-label">Practice · evaluates</span><h3>Evaluator</h3><p>Plans experiments, measures outcomes, and documents the results.</p></article>
      </div>
      <p class="content-copy content-copy-spaced">Some projects also include mathematical modelling, data analysis, or privacy-preserving cryptographic design, allowing members to specialize while contributing to a shared result.</p>
    </section>
    <section class="content-section">
      <h2 class="content-heading">What guides our work</h2>
      <div class="content-grid">
        <article class="content-card principle-card"><span class="card-label">01</span><h3>Supervision</h3><p>Each team has a professional supervisor who helps shape the research question, plan the work, guide technical and methodological decisions, and give feedback while the team develops its results.</p></article>
        <article class="content-card principle-card"><span class="card-label">02</span><h3>Open Source</h3><p>When possible, projects share reusable code, tools, datasets, and experimental insights so that other researchers and practitioners can build on the work.</p></article>
        <article class="content-card principle-card"><span class="card-label">03</span><h3>Teamwork as Training</h3><p>Members practice coordinating shared tasks, dividing responsibilities, communicating findings, and bringing different contributions together into one research outcome.</p></article>
      </div>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
