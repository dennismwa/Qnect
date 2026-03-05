<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Question
{
    public function getByCategory(int $categoryId, int $limit = 100): array
    {
        $stmt = Database::get()->prepare('SELECT * FROM questions WHERE category_id = ? AND is_public = 1 AND is_approved = 1 ORDER BY id ASC LIMIT ?');
        $stmt->execute([$categoryId, $limit]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            if (!empty($r['options'])) {
                $r['options'] = json_decode($r['options'], true) ?? [];
            }
        }
        return $rows;
    }

    public function getByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::get()->prepare("SELECT * FROM questions WHERE id IN ($placeholders) AND is_public = 1 AND is_approved = 1");
        $stmt->execute(array_values($ids));
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            if (!empty($r['options'])) {
                $r['options'] = json_decode($r['options'], true) ?? [];
            }
        }
        return $rows;
    }

    public function getById(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM questions WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['options'])) {
            $row['options'] = json_decode($row['options'], true) ?? [];
        }
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $pdo = Database::get();
        $options = isset($data['options']) ? json_encode($data['options']) : null;
        $stmt = $pdo->prepare('INSERT INTO questions (category_id, question_text, question_type, options, difficulty, is_public, created_by, is_approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['category_id'],
            $data['question_text'],
            $data['question_type'] ?? 'text',
            $options,
            $data['difficulty'] ?? null,
            isset($data['is_public']) ? (int) $data['is_public'] : 1,
            $data['created_by'] ?? null,
            isset($data['is_approved']) ? (int) $data['is_approved'] : 1,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $options = isset($data['options']) ? json_encode($data['options']) : null;
        $stmt = Database::get()->prepare('UPDATE questions SET category_id = ?, question_text = ?, question_type = ?, options = ?, difficulty = ?, is_public = ?, is_approved = ? WHERE id = ?');
        $stmt->execute([
            $data['category_id'],
            $data['question_text'],
            $data['question_type'] ?? 'text',
            $options,
            $data['difficulty'] ?? null,
            isset($data['is_public']) ? (int) $data['is_public'] : 1,
            isset($data['is_approved']) ? (int) $data['is_approved'] : 1,
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM questions WHERE id = ?')->execute([$id]);
    }

    public function listForAdmin(int $page = 1, int $perPage = 20, ?int $categoryId = null): array
    {
        $offset = ($page - 1) * $perPage;
        $where = $categoryId ? 'WHERE category_id = ?' : '';
        $params = $categoryId ? [$categoryId, $perPage, $offset] : [$perPage, $offset];
        $sql = "SELECT q.*, c.name as category_name FROM questions q LEFT JOIN categories c ON q.category_id = c.id $where ORDER BY q.id DESC LIMIT " . ($categoryId ? '? , ?' : '?, ?');
        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countForAdmin(?int $categoryId = null): int
    {
        $sql = 'SELECT COUNT(*) FROM questions';
        if ($categoryId) {
            $stmt = Database::get()->prepare($sql . ' WHERE category_id = ?');
            $stmt->execute([$categoryId]);
        } else {
            $stmt = Database::get()->query($sql);
        }
        return (int) $stmt->fetchColumn();
    }
}
