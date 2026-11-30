<?php
/**
 * Direct requests to internal files (includes/, pages/, bin/, logs/) end here.
 * Every internal file starts with:
 *   if (!defined('SITE')) { require __DIR__ . '/deny.php'; }   (path adjusted per folder)
 * The attempt is written to the access log as "blocked" and answered with 404.
 */
if (!defined('SITE_REQUEST_BLOCKED')) define('SITE_REQUEST_BLOCKED', true);
if (!defined('SITE')) define('SITE', true);
require_once __DIR__ . '/bootstrap.php';
http_response_code(404);
exit;
