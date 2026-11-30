<?php

if (!defined('SITE')) { http_response_code(404); exit; }
require_once __DIR__ . '/content-data.php';
$newsItems = load_content_records('news');
