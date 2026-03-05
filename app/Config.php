<?php

declare(strict_types=1);

namespace App;

/**
 * Application configuration (env-safe).
 * Copy to config.local.php and set your values for production.
 */
class Config
{
    private static ?array $data = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        if (self::$data === null) {
            self::$data = self::load();
        }
        $keys = explode('.', $key);
        $value = self::$data;
        foreach ($keys as $k) {
            $value = $value[$k] ?? $default;
            if ($value === $default && $k !== end($keys)) {
                return $default;
            }
        }
        return $value;
    }

    private static function load(): array
    {
        $base = [
            'app' => [
                'name' => 'Qnect',
                'env' => 'production',
                'debug' => false,
                'url' => 'https://yoursite.com',
                'timezone' => 'UTC',
            ],
            'db' => [
                'host' => 'localhost',
                'name' => 'qnect_db',
                'user' => 'root',
                'pass' => '',
                'charset' => 'utf8mb4',
            ],
            'security' => [
                'csrf_token_name' => '_token',
                'session_lifetime' => 7200,
                'password_min_length' => 8,
                'rate_limit_confessions' => 5,
                'rate_limit_window' => 3600,
            ],
            'pagination' => [
                'per_page' => 12,
                'admin_per_page' => 20,
            ],
        ];

        $localPath = dirname(__DIR__) . '/config.local.php';
        if (is_file($localPath)) {
            $local = require $localPath;
            $base = array_replace_recursive($base, $local);
        }
        return $base;
    }
}
