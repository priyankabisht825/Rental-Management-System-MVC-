<?php
require_once __DIR__ . '/env.php';
env_load(dirname(__DIR__) . '/.env');

//approot

define('APPROOT', dirname(__DIR__) . '/app');


//url root

$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
);
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/.');
if ($basePath === '/public') {
    $basePath = '';
} elseif (str_ends_with($basePath, '/public')) {
    $basePath = substr($basePath, 0, -7);
}

define('BASEPATH', $basePath !== '' ? $basePath : '');
define('URLROOT', $scheme . '://' . $host . BASEPATH);


//project root

define('ROOTPATH', dirname(__DIR__));

require_once ROOTPATH . '/app/helpers/func.php';


//app name

define('SITENAME', (string) env_value('APP_NAME', 'RealSpace'));


//database config

define('DB_HOST', (string) env_value('DB_HOST', 'localhost'));
define('DB_USER', (string) env_value('DB_USER', 'root'));
define('DB_PASS', (string) env_value('DB_PASS', ''));
define('DB_NAME', (string) env_value('DB_NAME', 'rental_system1'));


//defualt timezone

date_default_timezone_set((string) env_value('APP_TIMEZONE', 'Asia/Kolkata'));


//error reporting

error_reporting(E_ALL);
ini_set('display_errors', env_value('APP_DEBUG', true) ? '1' : '0');
