<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Category
{
    public function all(bool $activeOnly = true): array
    {
        $sql = 'SELECT * FROM categories';
        if ($activeOnly) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, name ASC';
        return Database::get()->query($sql)->fetchAll();
    }

    public function getBySlug(string $slug): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM categories WHERE slug = ? AND is_active = 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getById(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getQuestionCount(int $categoryId): int
    {
        $stmt = Database::get()->prepare('SELECT COUNT(*) FROM questions WHERE category_id = ? AND is_public = 1 AND is_approved = 1');
        $stmt->execute([$categoryId]);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $pdo = Database::get();
        $stmt = $pdo->prepare('INSERT INTO categories (name, slug, description, icon, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'] ?? '',
            $data['icon'] ?? '',
            (int) ($data['sort_order'] ?? 0),
            isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = Database::get()->prepare('UPDATE categories SET name = ?, slug = ?, description = ?, icon = ?, sort_order = ?, is_active = ? WHERE id = ?');
        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'] ?? '',
            $data['icon'] ?? '',
            (int) ($data['sort_order'] ?? 0),
            isset($data['is_active']) ? (int) $data['is_active'] : 1,
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
    }
}
