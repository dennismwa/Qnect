<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class ConfessionLink
{
    public function create(?int $userId = null, ?string $title = null): string
    {
        $slug = bin2hex(random_bytes(8));
        $pdo = Database::get();
        $stmt = $pdo->prepare('INSERT INTO confession_links (slug, user_id, title) VALUES (?, ?, ?)');
        $stmt->execute([$slug, $userId, $title]);
        return $slug;
    }

    public function getBySlug(string $slug): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM confession_links WHERE slug = ?');
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    /** Confession links created by this user (for dashboard). */
    public function getByUserId(int $userId): array
    {
        $stmt = Database::get()->prepare('SELECT id, slug, title, created_at FROM confession_links WHERE user_id = ? ORDER BY created_at DESC LIMIT 50');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
