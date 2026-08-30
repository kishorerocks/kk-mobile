<?php
/**
 * PHP Built-in Server Router for KK Store
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove /kk-store prefix if present
$cleanUri = preg_replace('#^/kk-store#', '', $uri);
if ($cleanUri === '' || $cleanUri === '/') {
    $cleanUri = '/index.php';
}

$filePath = __DIR__ . $cleanUri;

// If it's an existing static file (css, js, image, etc.), serve it with proper Content-Type
if (file_exists($filePath) && !is_dir($filePath) && !preg_match('#\.php$#i', $filePath)) {
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    $mimes = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'application/javascript; charset=UTF-8',
        'json' => 'application/json; charset=UTF-8',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject'
    ];
    $contentType = $mimes[$ext] ?? mime_content_type($filePath) ?: 'application/octet-stream';
    header('Content-Type: ' . $contentType);
    header('Content-Length: ' . filesize($filePath));
    header('Cache-Control: public, max-age=3600');
    readfile($filePath);
    return true;
}

// If it's an existing PHP file
if (file_exists($filePath) && !is_dir($filePath) && preg_match('#\.php$#i', $filePath)) {
    $_SERVER['SCRIPT_NAME'] = $cleanUri;
    $_SERVER['PHP_SELF'] = $cleanUri;
    require $filePath;
    return true;
}

// If it's a directory with an index.php (e.g., /admin/)
if (is_dir($filePath) && file_exists(rtrim($filePath, '/') . '/index.php')) {
    $cleanUri = rtrim($cleanUri, '/') . '/index.php';
    $_SERVER['SCRIPT_NAME'] = $cleanUri;
    $_SERVER['PHP_SELF'] = $cleanUri;
    require __DIR__ . $cleanUri;
    return true;
}

// If file exists with .php extension added
if (file_exists($filePath . '.php')) {
    $_SERVER['SCRIPT_NAME'] = $cleanUri . '.php';
    $_SERVER['PHP_SELF'] = $cleanUri . '.php';
    require $filePath . '.php';
    return true;
}

// Fallback to index.php
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
require __DIR__ . '/index.php';
