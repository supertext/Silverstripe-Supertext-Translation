<?php
// Router for PHP's built-in server (local development): php -S 127.0.0.1:8096 -t public ../router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// nosemgrep: tainted-filename -- local development router; returning false hands the request to PHP's built-in server, which serves only files under its document root
if ($path !== '/' && is_file($_SERVER['DOCUMENT_ROOT'] . $path)) { return false; }
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $_SERVER['DOCUMENT_ROOT'] . '/index.php';
