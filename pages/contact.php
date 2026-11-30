<?php
if (!defined('SITE')) { http_response_code(404); exit; }
$pageTitle = 'Contact';
$activePage = 'contact';
$pageHeading = 'Contact the Lab';
$pageIntro = 'Reach out about student projects, research collaboration, or general questions about the ELTE Cybersecurity Lab.';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <article class="content-card contact-card">
      <span class="card-label">Faculty of Informatics · Department of Computer Algebra</span>
      <h2>ELTE Cybersecurity Lab</h2>
      <p>ELTE Eötvös Loránd University<br>Faculty of Informatics<br>Department of Computer Algebra</p>
      <p>H-1117 Budapest, Pázmány Péter sétány 1/C, Hungary</p>
      <div class="contact-actions">
<p>For inquiries, please contact the lab manager at:
  <a href="mailto:alshawki@inf.elte.hu">alshawki@inf.elte.hu</a>.
</p>        <a class="btn btn-outline" href="https://github.com/elte-cybersec" target="_blank" rel="noopener noreferrer">Lab on GitHub</a>
      </div>
    </article>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
