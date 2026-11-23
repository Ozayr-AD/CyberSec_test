<?php
// Router for PHP's built-in development server. Apache deployments use .htaccess.
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($requestPath);

if (str_contains($path, "\0") || str_contains($path, '\\')
    || in_array('..', explode('/', $path), true)) {
    http_response_code(400);
    exit('Bad request.');
}

$path = '/' . ltrim($path, '/');

// Browsers commonly request this conventional location even when the page
// declares a custom icon URL. Serve the same project favicon for that request.
if ($path === '/favicon.ico') {
    $path = '/assets/icon-favicons/favicon.ico';
}

if (preg_match('#^/\.(?!well-known(?:/|$))#i', $path)
    || preg_match('#^/(?:auth|data|includes|pages)(?:/|$)#i', $path)) {
    http_response_code(404);
    exit('Not found.');
}
if (preg_match('#^/hu(?:/|$)#i', $path)) {
    http_response_code(404);
    exit('Hungarian pages are not available yet.');
}

$publicRoutes = [
    'news', 'research', 'operations', 'codebases', 'publications',
    'projects', 'tools', 'gallery', 'contact', 'team', 'partners',
];
$localizedPublicRoutes = array_fill_keys($publicRoutes, true);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$query = $_SERVER['QUERY_STRING'] ?? '';
$redirect = static function (string $location) use ($query): void {
    header('Location: ' . $location . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
};

if ($path === '/' || $path === '/index.php') {
    $redirect('/en/home');
}
if (in_array($path, array_map(static fn($route) => '/' . $route . '.php', $publicRoutes), true)
    && in_array($method, ['GET', 'HEAD'], true)) {
    $route = basename($path, '.php');
    $redirect('/en/' . $route);
}
if ($path === '/en' || $path === '/en/') {
    $redirect('/en/home');
}
if (in_array($path, ['/en/index.php', '/en/home.php'], true)) {
    $redirect('/en/home');
}
foreach ($publicRoutes as $route) {
    if ($path === '/en/' . $route . '.php') {
        $redirect('/en/' . $route);
    }
}

$target = null;
if ($path === '/en/home') {
    $target = 'index.php';
} elseif ($path === '/en/news') {
    $target = 'news.php';
} elseif (preg_match('#^/en/([a-z-]+)/?$#', $path, $match)
    && isset($localizedPublicRoutes[$match[1]])) {
    $target = $match[1] . '.php';
} elseif (in_array($path, ['/admin/login.php', '/admin/logout.php', '/news-add.php'], true)) {
    $target = ltrim($path, '/');
} elseif (preg_match('#^/en/(admin/(?:login|logout)\.php|news-add\.php)$#', $path, $match)) {
    $target = $match[1];
}

if ($target !== null) {
    $targetFile = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $target);
    if (!is_file($targetFile)) {
        http_response_code(404);
        exit('Not found.');
    }
    $_SERVER['SCRIPT_NAME'] = '/' . str_replace(DIRECTORY_SEPARATOR, '/', $target);
    $_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'];
    $_SERVER['SCRIPT_FILENAME'] = $targetFile;
    require $targetFile;
    exit;
}

// Serve shared assets through /en/assets/... without duplicating the assets tree.
$assetUrl = str_starts_with($path, '/en/assets/') ? substr($path, 3) : $path;
if (str_starts_with($assetUrl, '/assets/')) {
    $assetsRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'assets');
    $assetFile = realpath(__DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $assetUrl));
    if ($assetsRoot !== false && $assetFile !== false
        && str_starts_with($assetFile, $assetsRoot . DIRECTORY_SEPARATOR)
        && is_file($assetFile)) {
        if (strtolower(pathinfo($assetFile, PATHINFO_EXTENSION)) === 'php') {
            http_response_code(404);
            exit('Not found.');
        }
        header('Content-Type: ' . (mime_content_type($assetFile) ?: 'application/octet-stream'));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=3600');
        readfile($assetFile);
        exit;
    }
}

if (is_file(__DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $path))) {
    return false;
}

http_response_code(404);
exit('Not found.');
