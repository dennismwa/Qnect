<?php

declare(strict_types=1);

if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $rel = substr($class, $len);
    $file = __DIR__ . '/app/' . str_replace('\\', '/', $rel) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// Load config early for debug mode
$timezone = \App\Config::get('app.timezone', 'UTC');
date_default_timezone_set($timezone);

if (\App\Config::get('app.debug')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Request path: from rewrite (url=) or from REQUEST_URI (when rewrite doesn't run or app is in subdirectory)
$url = $_GET['url'] ?? null;
if ($url === null || $url === '') {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($requestUri, PHP_URL_PATH);
    if ($path === false || $path === null) {
        $path = '/';
    }
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
    $scriptDir = $scriptDir === '.' ? '' : rtrim($scriptDir, '/');
    if ($scriptDir !== '' && strpos($path, $scriptDir) === 0) {
        $path = substr($path, strlen($scriptDir)) ?: '/';
    }
    $url = trim($path, '/');
}

$router = new \App\Router($url, $_SERVER['REQUEST_METHOD'] ?? 'GET');

require __DIR__ . '/routes/web.php';

try {
    $router->dispatch();
} catch (\Throwable $e) {
    if (\App\Config::get('app.debug')) {
        throw $e;
    }
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><title>Error</title></head><body><h1>Something went wrong</h1><p>Please try again later. If the problem continues, enable debug mode in config.local.php to see details.</p></body></html>';
}
