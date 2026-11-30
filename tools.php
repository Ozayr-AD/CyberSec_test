<?php
if (!defined('SITE')) define('SITE', true);
require_once __DIR__ . '/includes/bootstrap.php';
// Hidden until the mini apps are redesigned; switch SITE_MINI_APPS_ENABLED in includes/bootstrap.php.
require_once __DIR__ . '/pages/' . (SITE_MINI_APPS_ENABLED ? 'tools.php' : 'not-found.php');
