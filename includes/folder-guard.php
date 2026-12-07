<?php
/**
 * Folder guard. Every folder without its own page (assets/, data/, includes/, …)
 * has an index.php that only requires this file, so a folder address such as
 * /assets/ shows the site's error page instead of a list of the folder's files.
 *
 * The answer also shows whether the server reads .htaccess (it sets SITE_HTACCESS):
 *   .htaccess read     403 "Access denied"
 *   .htaccess ignored  404 "Page not found"
 * Both are logged as "blocked" in the access log.
 */
$guardEntry = str_replace('\\', '/', (string) (get_included_files()[0] ?? ''));
if ($guardEntry === str_replace('\\', '/', __FILE__)) { require __DIR__ . '/deny.php'; }

// How many folders below the site root the requested index.php is, so the page's links and CSS still point to the root.
$guardRoot = str_replace('\\', '/', dirname(__DIR__));
$guardFolder = dirname($guardEntry);
$guardRelative = str_starts_with($guardFolder . '/', $guardRoot . '/') ? trim(substr($guardFolder, strlen($guardRoot)), '/') : '';
define('SITE_URL_DEPTH', $guardRelative === '' ? 0 : substr_count($guardRelative, '/') + 1);
define('SITE_FOLDER_GUARD', true);
if (!defined('SITE')) define('SITE', true);
require_once __DIR__ . '/bootstrap.php';

$guardHtaccess = (string) (getenv('SITE_HTACCESS') ?: ($_SERVER['SITE_HTACCESS'] ?? $_SERVER['REDIRECT_SITE_HTACCESS'] ?? ''));
$errorStatus = $guardHtaccess !== '' ? 403 : 404;
require __DIR__ . '/../pages/not-found.php';
exit;
