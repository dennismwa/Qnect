<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

/**
 * Single PDO connection for the app.
 */
class Database
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $c = Config::get('db');
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $c['host'],
                $c['name'],
                $c['charset']
            );
            $opts = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            try {
                self::$pdo = new PDO($dsn, $c['user'], $c['pass'], $opts);
            } catch (PDOException $e) {
                if (Config::get('app.debug')) {
                    throw $e;
                }
                throw new \RuntimeException('Database connection failed.');
            }
        }
        return self::$pdo;
    }
}
