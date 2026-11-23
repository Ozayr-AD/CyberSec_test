<?php
require_once __DIR__ . '/../auth/AdminAuth.php';

AdminAuth::startSession();
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
$base = AdminAuth::baseUrl();
$message = '';

if (AdminAuth::check()) {
    header('Location: ' . $base . 'news.php', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!AdminAuth::validCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $message = 'Your session expired. Reload this page and try again.';
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        if (!is_string($username) || !is_string($password)) {
            $message = 'The username or password is incorrect.';
        } else {
            try {
                if (AdminAuth::login($username, $password)) {
                    header('Location: ' . $base . 'news.php', true, 303);
                    exit;
                }
                $message = 'The username or password is incorrect.';
            } catch (Throwable $exception) {
                error_log('Admin JSON authentication unavailable: ' . $exception->getMessage());
                http_response_code(503);
                $message = 'Admin sign-in is temporarily unavailable.';
            }
        }
    }
}
$csrfToken = AdminAuth::csrfToken();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin sign-in · ELTE Cybersecurity Lab</title>
  <link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/css/base.css">
  <style>
    body { min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f3f8f8; }
    .admin-login { width: min(100%, 440px); padding: clamp(24px, 6vw, 42px); border: 1px solid #d6e6e6; border-radius: 18px; background: #fff; box-shadow: 0 18px 48px rgba(0, 87, 91, .1); }
    .admin-login h1 { margin: 0 0 8px; color: #18363a; font-size: 26px; }
    .admin-login p { margin: 0 0 24px; color: #53676a; }
    .admin-login label { display: block; margin: 16px 0 6px; color: #18363a; font-weight: 600; }
    .admin-login input { width: 100%; min-height: 46px; padding: 10px 12px; border: 1px solid #b9cece; border-radius: 8px; font: inherit; }
    .admin-login button { width: 100%; margin-top: 22px; border: 0; cursor: pointer; }
    .admin-login .admin-login-message { margin: 0 0 16px; padding: 10px 12px; border-radius: 8px; background: #fff2ef; color: #8a2e24; }
    .admin-login-back { display: inline-block; margin-top: 20px; color: #00686c; font-weight: 600; }
  </style>
</head>
<body>
  <main class="admin-login">
    <h1>Admin sign-in</h1>
    <p>Sign in to manage lab news updates.</p>
    <?php if ($message !== ''): ?><p class="admin-login-message" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form method="post" action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>admin/login.php">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <label for="admin-username">Username</label>
      <input id="admin-username" name="username" type="text" autocomplete="username" maxlength="190" required>
      <label for="admin-password">Password</label>
      <input id="admin-password" name="password" type="password" autocomplete="current-password" maxlength="1024" required>
      <button class="btn btn-primary" type="submit">Sign in</button>
    </form>
    <a class="admin-login-back" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>news.php">Return to news</a>
  </main>
</body>
</html>
