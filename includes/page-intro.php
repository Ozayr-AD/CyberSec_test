<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
/**
 * Shared page intro: breadcrumb, optional meta line, heading, and lede.
 * Used by every page except the homepage.
 *
 * Pages may set before including this file:
 *   $pageHeading       heading text (defaults to $pageTitle)
 *   $pageIntro         lede text below the heading
 *   $pageBreadcrumb    extra levels between "Home" and the current page: [[label, url], ...]
 *   $breadcrumbCurrent label of the current page in the breadcrumb (defaults to $pageTitle)
 *   $pageIntroMeta     trusted HTML shown above the heading (for example a news item's category and date)
 */
$pageHeading = $pageHeading ?? $pageTitle;
$pageIntro = $pageIntro ?? '';
$pageBreadcrumb = $pageBreadcrumb ?? [];
$breadcrumbCurrent = $breadcrumbCurrent ?? $pageTitle;
$pageIntroMeta = $pageIntroMeta ?? '';
?>
<section id="main-content" class="page-intro" aria-labelledby="page-title">
  <div class="container">
    <nav class="page-breadcrumb" aria-label="<?= t('Breadcrumb', 'Morzsamenü') ?>">
      <a href="<?= e(page_url('index.php')) ?>"><?= t('Home', 'Kezdőlap') ?></a><span aria-hidden="true">/</span>
      <?php foreach ($pageBreadcrumb as [$crumbLabel, $crumbUrl]): ?>
        <a href="<?= e($crumbUrl) ?>"><?= e($crumbLabel) ?></a><span aria-hidden="true">/</span>
      <?php endforeach; ?>
      <span aria-current="page"><?= e($breadcrumbCurrent) ?></span>
    </nav>
    <?php if ($pageIntroMeta !== ''): ?>
      <?= $pageIntroMeta ?>
    <?php endif; ?>
    <h1 id="page-title"><?= e($pageHeading) ?></h1>
    <?php if ($pageIntro !== ''): ?>
      <p class="page-lede"><?= e($pageIntro) ?></p>
    <?php endif; ?>
  </div>
</section>
