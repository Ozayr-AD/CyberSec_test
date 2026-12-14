<?php
if (!defined('SITE')) define('SITE', true);
require_once __DIR__ . '/includes/bootstrap.php';
// A Mini App: hidden together with tools.php when SITE_MINI_APPS_ENABLED is false.
require_once __DIR__ . '/pages/' . (SITE_MINI_APPS_ENABLED ? 'cipher.php' : 'not-found.php');
