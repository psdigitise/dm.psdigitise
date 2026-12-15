<?php
/**
 * router.php - ONLY for PHP's built-in server:
 *   php -S 0.0.0.0:8080 router.php
 * Mimics the important .htaccess rules (clean URLs, sitemap, blocked files).
 * Not needed on Apache/nginx.
 */
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

// Block dotfiles, internal folders, config/diagnostic files, archives, logs
if (preg_match('#(^|/)\.|^/_private/|^/PHPMailer-master/|^/knowledge|^/(mailtest|db_check|config|db_config|mail_config)\.php$|\.(sql|zip|rar|tar|gz|bak|ini|log|env)$#i', $path)) {
    http_response_code(403);
    exit('Forbidden');
}

// Lead endpoint: POST only
if (preg_match('#^/process_lead(\.php)?$#', $path) && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(403);
    exit('Forbidden');
}

// Dynamic sitemap
if ($path === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}

// Home
if ($path === '/' || $path === '/index' || $path === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

// Real files (css, js, images, .php pages) are served normally
if (is_file(__DIR__ . $path)) {
    return false;
}

// Clean URL: /about -> about.php
$clean = rtrim($path, '/');
if ($clean !== '' && is_file(__DIR__ . $clean . '.php')) {
    require __DIR__ . $clean . '.php';
    return true;
}

// Not found
http_response_code(404);
require __DIR__ . '/404.php';
return true;
