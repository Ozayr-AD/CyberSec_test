<?php
if (!defined('SITE')) { http_response_code(404); exit; }
$pageKicker = $pageKicker ?? 'ELTE Cybersecurity Lab';
$pageHeading = $pageHeading ?? $pageTitle;
$pageIntro = $pageIntro ?? '';
?>
<section id="main-content" class="page-intro">
  <div class="container">
    <p class="page-kicker"><?= htmlspecialchars($pageKicker, ENT_QUOTES, 'UTF-8') ?></p>
    <h1><?= htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8') ?></h1>
    <?php if ($pageIntro !== ''): ?>
      <p class="page-lede"><?= htmlspecialchars($pageIntro, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
  </div>
</section>
