<?php
// dev/router.php
// Router for PHP's built-in dev server. Never used by nginx/PHP-FPM.
//
// Does what nginx does on the real server:
// - /auth/...  -> this repo's public/ folder (the login portal)
// - anything else -> the dashboard folder in UNIFIT_SITE_ROOT (e.g. /var/www/html),
//   or also public/ when UNIFIT_SITE_ROOT is not set (local testing with ./test.sh).
// - Unknown paths give a real 404. Without this router the built-in server silently
//   serves index.php for them, which causes redirect loops.
//
// Run on the server, as the same user as PHP-FPM so sessions and storage/ are shared:
//   sudo -u www-data env UNIFIT_SITE_ROOT=/var/www/html php -S 0.0.0.0:8080 /srv/Unifit-login-portal/dev/router.php

$public = realpath(__DIR__ . '/../public');
$site = getenv('UNIFIT_SITE_ROOT') ? realpath(getenv('UNIFIT_SITE_ROOT')) : false;
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

if ($path === '/auth' || str_starts_with($path, '/auth/')) {
    $root = $public;
    $path = substr($path, 5);
} elseif ($site !== false) {
    $root = $site;
    // Same as the recommended nginx rules: never serve the DB config or hidden files.
    if (str_starts_with($path, '/src/') || str_contains($path, '/.')) {
        http_response_code(403);
        exit('403 Forbidden');
    }
} else {
    $root = $public;
}

if ($path === '') {
    $path = '/';
}
if (str_ends_with($path, '/')) {
    $path .= 'index.php';
}

$file = realpath($root . $path);
if ($file !== false && is_dir($file)) {
    $file = realpath($file . '/index.php');
}
if ($file === false || !is_file($file) || !str_starts_with($file, $root . '/')) {
    http_response_code(404);
    exit('404 Not found: ' . htmlspecialchars($path));
}

if (str_ends_with($file, '.php')) {
    chdir(dirname($file));
    $_SERVER['SCRIPT_FILENAME'] = $file;
    require $file;
    return true;
}

$types = ['css' => 'text/css', 'js' => 'text/javascript', 'ico' => 'image/x-icon',
          'png' => 'image/png', 'svg' => 'image/svg+xml', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
          'gif' => 'image/gif', 'webp' => 'image/webp', 'woff' => 'font/woff', 'woff2' => 'font/woff2',
          'html' => 'text/html', 'json' => 'application/json', 'txt' => 'text/plain'];
header('Content-Type: ' . ($types[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? 'application/octet-stream'));
readfile($file);
return true;
