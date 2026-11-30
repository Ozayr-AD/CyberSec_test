<?php
if (!defined('SITE')) { http_response_code(404); exit; }
// Shared status badge indicating that the website is still under production.
?>

<aside class="under-production-banner" role="status" aria-label="Website status">
    <span class="box under-production-icon" aria-hidden="true">
        <svg class="svg" viewBox="0 0 40 40" focusable="false">
            <path d="M20 5 37 34H3L20 5Zm0 10v9m0 5v1" />
        </svg>
        <span class="circle-overlay"></span>
    </span>
    <div class="under-production-content">
        <p class="under-production-text">Under Production</p>
        <p class="under-production-message">This website is currently under production. Some features may not be fully functional or available yet.</p>
    </div>
</aside>
