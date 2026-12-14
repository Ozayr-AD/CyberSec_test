<?php
/**
 * Loaded first by every page (the root *.php files). Holds the site settings.
 *
 * Internal files requested directly from a browser load includes/deny.php,
 * which comes here in "blocked" mode: the attempt is written to the access
 * log and answered with 404. Requesting this file directly does the same.
 */
if (!defined('SITE')) {
  define('SITE_REQUEST_BLOCKED', true);
  define('SITE', true);
}

ini_set('display_errors', '0');

/* ---------- Settings ---------- */

/** Public address used for canonical URLs, hreflang links, and the sitemap. */
const SITE_ORIGIN = 'https://cyberseclab.elte.hu';

/** false hides the Mini Apps (tools.php, cipher.php, security-gauntlet.php) and their menu link. */
const SITE_MINI_APPS_ENABLED = true;

/** Shows the English/Magyar switch in the navigation. */
const SITE_HUNGARIAN_ENABLED = true;

/**
 * Lab manager's email address as shown on the site: plain text with [at] instead of @,
 * never a mailto: link, so address-harvesting bots cannot pick it up.
 */
const SITE_LAB_MANAGER_EMAIL = 'alshawki[at]inf.elte.hu';

/** Access log: one line per request in SITE_LOG_DIR/access-YYYY-MM-DD.php (see includes/access-log.php). */
const SITE_ACCESS_LOG_ENABLED = true;

/**
 * Folder for the access log. The files cannot be read over the web even inside
 * the web root (each starts with a PHP line that answers 404), but a folder
 * outside the web root is safest if the host allows it. The web server must be able to write here.
 */
const SITE_LOG_DIR = __DIR__ . '/../logs';

/** Days to keep access log files; older files are deleted automatically. Keep in line with the privacy notice. */
const SITE_LOG_RETENTION_DAYS = 30;

/**
 * IP addresses of reverse proxies in front of the site, if ELTE IT uses any.
 * Only for requests from these is the X-Forwarded-For header trusted to find the visitor's IP.
 */
const SITE_TRUSTED_PROXIES = [];

/* ---------- Start-up ---------- */

require_once __DIR__ . '/access-log.php';
access_log_start();

if (defined('SITE_REQUEST_BLOCKED')) {
  http_response_code(404);
  exit;
}

require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/content-data.php';
