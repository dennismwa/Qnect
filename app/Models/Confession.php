<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Confession
{
    public function add(int $linkId, string $message, ?string $emoji = null, ?string $ipHash = null, ?string $mediaPath = null): void
    {
        $stmt = Database::get()->prepare('INSERT INTO confessions (link_id, message, emoji, media_path, ip_hash, is_approved) VALUES (?, ?, ?, ?, ?, 1)');
        $stmt->execute([$linkId, $message, $emoji, $mediaPath, $ipHash]);
    }

    public function getByLinkId(int $linkId): array
    {
        $stmt = Database::get()->prepare('SELECT * FROM confessions WHERE link_id = ? AND is_approved = 1 ORDER BY created_at DESC');
        $stmt->execute([$linkId]);
        return $stmt->fetchAll();
    }

    /** Count messages for a confession link. */
    public function countByLinkId(int $linkId): int
    {
        $stmt = Database::get()->prepare('SELECT COUNT(*) FROM confessions WHERE link_id = ? AND is_approved = 1');
        $stmt->execute([$linkId]);
        return (int) $stmt->fetchColumn();
    }

    public function recordAnalytics(): void
    {
        $date = date('Y-m-d');
        $pdo = Database::get();
        $pdo->prepare('INSERT INTO analytics (date, games_created, responses_submitted, confessions_sent) VALUES (?, 0, 0, 0) ON DUPLICATE KEY UPDATE id=id')->execute([$date]);
        $pdo->prepare('UPDATE analytics SET confessions_sent = confessions_sent + 1 WHERE date = ?')->execute([$date]);
    }

    public function listForAdmin(int $page = 1, int $perPage = 50): array
    {
        $offset = ($page - 1) * $perPage;
        $stmt = Database::get()->prepare('SELECT c.*, cl.slug as link_slug FROM confessions c JOIN confession_links cl ON c.link_id = cl.id ORDER BY c.created_at DESC LIMIT ? OFFSET ?');
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    }

    public function approve(int $id): void
    {
        Database::get()->prepare('UPDATE confessions SET is_approved = 1 WHERE id = ?')->execute([$id]);
    }

    public function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM confessions WHERE id = ?')->execute([$id]);
    }

    public function countUnapproved(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM confessions WHERE is_approved = 0')->fetchColumn();
    }
}
