<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';
env_load(dirname(__DIR__) . '/.env');

defined('DB_HOST') || define('DB_HOST', (string) env_value('DB_HOST', 'localhost'));
defined('DB_USER') || define('DB_USER', (string) env_value('DB_USER', 'root'));
defined('DB_PASS') || define('DB_PASS', (string) env_value('DB_PASS', ''));
defined('DB_NAME') || define('DB_NAME', (string) env_value('DB_NAME', 'rental_system1'));

class DB
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        return self::$connection;
    }
}
