<?php
// dev/router.php
// Router for PHP's built-in dev server (used by ./test.sh only, never on the real server).
//
// - Pages also work under /auth/..., like on the real server, so src/config.php can
//   keep the server URLs (login_url => '/auth/login.php' etc.) while testing locally.
// - Unknown paths give a real 404. Without this router the built-in server silently
//   serves index.php for them, which caused a redirect loop on logout.

$public = realpath(__DIR__ . '/../public');
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

if ($path === '/auth' || str_starts_with($path, '/auth/')) {
    $path = substr($path, 5);
}
if ($path === '' || $path === '/') {
    $path = '/index.php';
}

$file = realpath($public . $path);
if ($file === false || !is_file($file) || !str_starts_with($file, $public . '/')) {
    http_response_code(404);
    exit('404 Not found: ' . htmlspecialchars($path));
}

if (str_ends_with($file, '.php')) {
    chdir(dirname($file));
    require $file;
    return true;
}

$types = ['css' => 'text/css', 'js' => 'text/javascript', 'ico' => 'image/x-icon',
          'png' => 'image/png', 'svg' => 'image/svg+xml', 'jpg' => 'image/jpeg'];
header('Content-Type: ' . ($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
readfile($file);
return true;
