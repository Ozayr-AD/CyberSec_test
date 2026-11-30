<?php
if (!defined('SITE')) { require __DIR__ . '/deny.php'; }
// Shared status badge indicating that the website is still under production.
// Delete this file to remove the banner from every page.
?>
<aside class="under-production-banner" role="status" aria-label="<?= t('Website status', 'A weboldal állapota') ?>">
    <span class="box under-production-icon" aria-hidden="true">
        <svg class="svg" viewBox="0 0 40 40" focusable="false">
            <path d="M20 5 37 34H3L20 5Zm0 10v9m0 5v1" />
        </svg>
        <span class="circle-overlay"></span>
    </span>
    <div class="under-production-content">
        <p class="under-production-text"><?= t('Under Production', 'Fejlesztés alatt') ?></p>
        <p class="under-production-message"><?= t('This website is currently under production. Some features may not be fully functional or available yet.', 'A weboldal jelenleg fejlesztés alatt áll. Egyes funkciók még nem működnek teljesen, vagy nem érhetők el.') ?></p>
    </div>
</aside>
