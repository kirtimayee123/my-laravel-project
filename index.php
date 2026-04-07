<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$projectFolder = '/slide-tackle-laravel';
if (strpos($uri, $projectFolder) === 0) {
    $uri = substr($uri, strlen($projectFolder));
}
if ($uri === '' || $uri === '/') $uri = '/';

$publicPath = realpath(__DIR__ . '/public');

// Serve static files directly via PHP
if ($uri !== '/' && file_exists($publicPath . $uri)) {
    $ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'webp'  => 'image/webp',
    ];
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
        readfile($publicPath . $uri);
        exit;
    }
}

// Fix Laravel routing — keep full subdirectory prefix for URL generation
$_SERVER['REQUEST_URI']  = '/' . ltrim($uri, '/');
$_SERVER['SCRIPT_NAME']  = '/slide-tackle-laravel/index.php';
$_SERVER['PHP_SELF']     = '/slide-tackle-laravel/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicPath . '/index.php';

chdir($publicPath);
require $publicPath . '/index.php';