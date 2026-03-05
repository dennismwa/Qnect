<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Game
{
    public function create(array $data): string
    {
        $token = bin2hex(random_bytes(16));
        $pdo = Database::get();
        $stmt = $pdo->prepare('INSERT INTO games (token, creator_id, creator_name, allow_anonymous, require_name, confession_mode, creator_answers) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $creatorAnswers = isset($data['creator_answers']) ? json_encode($data['creator_answers']) : null;
        $stmt->execute([
            $token,
            $data['creator_id'] ?? null,
            $data['creator_name'] ?? null,
            isset($data['allow_anonymous']) ? (int) $data['allow_anonymous'] : 1,
            isset($data['require_name']) ? (int) $data['require_name'] : 0,
            isset($data['confession_mode']) ? (int) $data['confession_mode'] : 0,
            $creatorAnswers,
        ]);
        $gameId = (int) $pdo->lastInsertId();
        $order = 0;
        $ins = $pdo->prepare('INSERT INTO game_questions (game_id, question_id, sort_order) VALUES (?, ?, ?)');
        foreach ($data['question_ids'] as $qid) {
            $ins->execute([$gameId, (int) $qid, $order++]);
        }
        return $token;
    }

    public function getByToken(string $token): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM games WHERE token = ?');
        $stmt->execute([$token]);
        $row = $stmt->fetch();
        if ($row && !empty($row['creator_answers'])) {
            $row['creator_answers'] = json_decode($row['creator_answers'], true) ?? [];
        }
        return $row ?: null;
    }

    public function getQuestions(string $token): array
    {
        $stmt = Database::get()->prepare('SELECT gq.question_id, gq.sort_order FROM game_questions gq JOIN games g ON gq.game_id = g.id WHERE g.token = ? ORDER BY gq.sort_order');
        $stmt->execute([$token]);
        $ids = [];
        while ($r = $stmt->fetch()) {
            $ids[(int) $r['sort_order']] = (int) $r['question_id'];
        }
        ksort($ids);
        $questionModel = new Question();
        return $questionModel->getByIds(array_values($ids));
    }

    public function updateCreatorAnswers(string $token, array $answers): void
    {
        $stmt = Database::get()->prepare('UPDATE games SET creator_answers = ? WHERE token = ?');
        $stmt->execute([json_encode($answers), $token]);
    }

    public function recordAnalytics(string $type): void
    {
        $date = date('Y-m-d');
        $pdo = Database::get();
        $pdo->prepare('INSERT INTO analytics (date, games_created, responses_submitted, confessions_sent) VALUES (?, 0, 0, 0) ON DUPLICATE KEY UPDATE id=id')->execute([$date]);
        if ($type === 'game') {
            $pdo->prepare('UPDATE analytics SET games_created = games_created + 1 WHERE date = ?')->execute([$date]);
        } elseif ($type === 'response') {
            $pdo->prepare('UPDATE analytics SET responses_submitted = responses_submitted + 1 WHERE date = ?')->execute([$date]);
        }
    }

    /** Games created by this user (for dashboard). */
    public function getByCreatorId(int $userId): array
    {
        $stmt = Database::get()->prepare('SELECT id, token, creator_name, created_at FROM games WHERE creator_id = ? ORDER BY created_at DESC LIMIT 50');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
