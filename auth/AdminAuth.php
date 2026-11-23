<?php
// app/controllers/AdminAuth.php



class AdminAuth
{
    public static function baseUrl(): string
    {
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if (is_string($requestPath)) {
            $routeSuffixes = [];
            $pageRoutes = [
                'home', 'news', 'research', 'operations', 'codebases', 'publications',
                'projects', 'tools', 'gallery', 'contact', 'team', 'partners',
            ];
            foreach (['en', 'hu'] as $locale) {
                foreach ($pageRoutes as $route) {
                    $routeSuffixes[] = '/' . $locale . '/' . $route;
                    $routeSuffixes[] = '/' . $locale . '/' . $route . '.php';
                }
                foreach (['news-add.php', 'admin/login.php', 'admin/logout.php'] as $route) {
                    $routeSuffixes[] = '/' . $locale . '/' . $route;
                }
            }
            $routeSuffixes = array_merge($routeSuffixes, [
                '/index.php', '/news-add.php', '/admin/login.php', '/admin/logout.php',
            ]);
            foreach ($pageRoutes as $route) {
                $routeSuffixes[] = '/' . $route . '.php';
            }

            foreach ($routeSuffixes as $suffix) {
                if (!str_ends_with($requestPath, $suffix)) {
                    continue;
                }
                $prefix = substr($requestPath, 0, -strlen($suffix));
                $decodedPrefix = rawurldecode($prefix);
                if (($prefix === '' || (str_starts_with($prefix, '/') && !str_starts_with($prefix, '//')))
                    && !str_contains($decodedPrefix, '\\')
                    && !preg_match('/[\x00-\x1F\x7F]/', $decodedPrefix)
                    && !in_array('..', explode('/', $decodedPrefix), true)) {
                    return $prefix === '' ? '/' : rtrim($prefix, '/') . '/';
                }
            }
        }

        $projectRoot = realpath(__DIR__ . '/..');
        $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');

        if ($projectRoot !== false && $documentRoot !== false) {
            $projectPath = str_replace('\\', '/', rtrim($projectRoot, '/\\'));
            $documentPath = str_replace('\\', '/', rtrim($documentRoot, '/\\'));
            if (strcasecmp($projectPath, $documentPath) === 0) {
                return '/';
            }
            $documentPrefix = rtrim($documentPath, '/') . '/';
            if (stripos($projectPath . '/', $documentPrefix) === 0) {
                $relativePath = substr($projectPath, strlen($documentPrefix));
                return '/' . trim($relativePath, '/') . '/';
            }
        }

        // Fallback for server aliases where DOCUMENT_ROOT is not an ancestor.
        $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
        $base = rtrim(dirname($scriptPath), '/');
        if (basename($base) === 'admin') {
            $base = rtrim(dirname($base), '/');
        }
        return $base === '' ? '/' : $base . '/';
    }

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => self::baseUrl(),
                'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function check(): bool
    {
        self::startSession();
        return isset($_SESSION['admin_user_id'])
            && is_int($_SESSION['admin_user_id'])
            && $_SESSION['admin_user_id'] > 0;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Cache-Control: no-store');
            header('Location: ' . self::baseUrl() . 'admin/login.php', true, 303);
            exit;
        }
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (!isset($_SESSION['admin_csrf_token']) || !is_string($_SESSION['admin_csrf_token'])) {
            $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['admin_csrf_token'];
    }

    public static function validCsrfToken($token): bool
    {
        self::startSession();
        return is_string($token)
            && isset($_SESSION['admin_csrf_token'])
            && is_string($_SESSION['admin_csrf_token'])
            && hash_equals($_SESSION['admin_csrf_token'], $token);
    }

    public static function login(string $username, string $password): bool
    {
        self::startSession();
        $username = trim($username);
        if ($username === '' || strlen($username) > 190 || $password === '' || strlen($password) > 1024) {
            return false;
        }

        $userFile = __DIR__ . '/../data/admin-users.json';
        $usersJson = @file_get_contents($userFile);
        if (!is_string($usersJson)) {
            throw new RuntimeException('Admin JSON user store is unavailable.');
        }
        $users = json_decode($usersJson, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($users)) {
            throw new RuntimeException('Admin JSON user store is invalid.');
        }

        $user = null;
        foreach ($users as $candidate) {
            if (!is_array($candidate)
                || !isset($candidate['id'], $candidate['username'], $candidate['password_hash'])
                || !is_int($candidate['id'])
                || !is_string($candidate['username'])
                || !is_string($candidate['password_hash'])) {
                continue;
            }
            if (hash_equals($candidate['username'], $username)) {
                $user = $candidate;
                break;
            }
        }

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Rotate the session identifier and CSRF token after authentication.
        session_regenerate_id(true);

        $_SESSION['admin_user_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));

        return true;
    }

    public static function logout(): void
    {
        self::startSession();
        $cookie = session_get_cookie_params();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $cookie['path'],
                'domain' => $cookie['domain'],
                'secure' => $cookie['secure'],
                'httponly' => $cookie['httponly'],
                'samesite' => $cookie['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }
}
