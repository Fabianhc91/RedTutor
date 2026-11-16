<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = '/redtutor';

if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

if ($uri === '') {
    $uri = '/';
}

$publicDir = realpath(__DIR__);
$assetPath = realpath(__DIR__ . '/' . ltrim($uri, '/'));

// Solo se sirven archivos que estén dentro de public/
if ($assetPath !== false
    && strpos($assetPath, $publicDir . DIRECTORY_SEPARATOR) === 0
    && is_file($assetPath)) {
    return false;
}

require_once __DIR__ . '/../routes/routes.php';
