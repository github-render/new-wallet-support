<?php
  
session_start();

define("HTML_DIR", __DIR__);

define("EMAIL_DIR", __DIR__ . DIRECTORY_SEPARATOR . "assets" . DIRECTORY_SEPARATOR . "email" . DIRECTORY_SEPARATOR);

define("IMAGE_DIR", __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR);

define("PWA_DIR", __DIR__ . DIRECTORY_SEPARATOR . "assets" . DIRECTORY_SEPARATOR . "images" . DIRECTORY_SEPARATOR . "pwa" . DIRECTORY_SEPARATOR);

require_once('../vendor/autoload.php');

$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . "/../");

$dotenv->safeLoad();

require_once('../server/db.php');

use Server\Models\Cookie;

if (db_available()) {

    try {

        if (!isset($_COOKIE["pro"])) {

            $prefix = str_replace("https://","",node_env("NODE_DOMAIN", ""));

            $cookie = $prefix."-".Cookie::count()+1;

            setcookie("pro", $cookie, [
                'path' => '/',
                'secure' => true,
                'httponly' => true, 
                'samesite' => 'None'
            ]);
        } else {
            
            $cookie = $_COOKIE["pro"];
            
            $isSaved = Cookie::where('cookie', $cookie)->exists();

            if (!$isSaved) {
                Cookie::create(['cookie' => $cookie, 'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '', 'created_ip' => $_SERVER['REMOTE_ADDR'] ?? '']);
            }
        }

    } catch (\Throwable $e) {
        error_log("cookie tracking skipped: " . $e->getMessage());
    }
}

require_once('../server/app.php');

$app->run();