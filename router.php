<?php

$docroot = realpath(__DIR__ . '/public_html');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$file = realpath($docroot . $path);

if ($path !== '/' && $file !== false && str_starts_with($file, $docroot . DIRECTORY_SEPARATOR) && is_file($file)) {
    return false;
}

chdir($docroot);

require $docroot . '/index.php';
