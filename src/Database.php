<?php

declare(strict_types=1);

namespace Mattys\PowerMeter;

use PDO;

class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../config/database.php';
            $dsn = 'pgsql:host=' . $config["DB_HOST"] . ';port=' . $config["DB_PORT"] . ';dbname=' . $config["DB_NAME"];
            $pdo = new PDO($dsn, $config["DB_USER"], $config["DB_PASS"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
            self::$instance = $pdo;
        }
        return self::$instance;
    }
}
