<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Setting
{
    public function get(string $key): ?string
    {
        $stmt = Database::get()->prepare('SELECT `value` FROM settings WHERE `key` = ?');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? (string) $row['value'] : null;
    }

    public function set(string $key, string $value): void
    {
        $pdo = Database::get();
        $stmt = $pdo->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
        $stmt->execute([$key, $value]);
    }

    public function all(): array
    {
        $stmt = Database::get()->query('SELECT `key`, `value` FROM settings');
        $out = [];
        while ($row = $stmt->fetch()) {
            $out[$row['key']] = $row['value'];
        }
        return $out;
    }
}
