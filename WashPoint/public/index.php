<?php
// php -S: biarkan file statis (css/js/gambar) dilayani langsung oleh server
if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== '/' && $path !== '/index.php' && is_file(__DIR__ . $path)) return false;
}

ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.cookie_secure', !empty($_SERVER['HTTPS']) ? '1' : '0');
session_start();

require_once '../app/config/config.php';
require_once '../app/core/App.php';
require_once '../app/core/Helpers.php';
require_once '../app/core/Database.php';
require_once '../app/core/Auth.php';
require_once '../app/core/Controller.php';

Auth::restore();   // login otomatis dari cookie "Ingat perangkat ini"
new App();
