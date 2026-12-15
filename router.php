<?php
declare(strict_types=1);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$root = __DIR__;

$routes = [
    '/' => '/index.php',
    '/privacy' => '/privacy.php',
    '/terms' => '/terms.php',
    '/api/intake' => '/api/intake.php',
    '/api/intake.php' => '/api/intake.php',
];

if (isset($routes[$uri])) {
    require $root . $routes[$uri];
    return true;
}

if ($uri !== '/' && file_exists($root . $uri) && is_file($root . $uri)) {
    return false;
}

$cleanPhp = $root . rtrim($uri, '/') . '.php';
if ($uri !== '/' && is_file($cleanPhp)) {
    require $cleanPhp;
    return true;
}

http_response_code(404);
require $root . '/index.php';
return true;
