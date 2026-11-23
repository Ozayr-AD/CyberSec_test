<?php
require_once __DIR__ . '/../auth/AdminAuth.php';

AdminAuth::requireLogin();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
if (!AdminAuth::validCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Request rejected.');
}

$base = AdminAuth::baseUrl();
AdminAuth::logout();
header('Location: ' . $base . 'news.php', true, 303);
exit;
