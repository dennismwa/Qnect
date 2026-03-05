<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Answer
{
    public function save(int $gameId, int $questionId, string $value, ?string $responderName, bool $isCreator = false): void
    {
        $stmt = Database::get()->prepare('INSERT INTO answers (game_id, question_id, responder_name, answer_value, is_creator) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$gameId, $questionId, $responderName, $value, $isCreator ? 1 : 0]);
    }

    public function getByGame(int $gameId, bool $creatorOnly = false): array
    {
        $sql = 'SELECT * FROM answers WHERE game_id = ?';
        if ($creatorOnly) {
            $sql .= ' AND is_creator = 1';
        }
        $sql .= ' ORDER BY question_id';
        $stmt = Database::get()->prepare($sql);
        $stmt->execute([$gameId]);
        return $stmt->fetchAll();
    }

    public function getReceiverAnswersByGame(int $gameId): array
    {
        $stmt = Database::get()->prepare('SELECT * FROM answers WHERE game_id = ? AND is_creator = 0 ORDER BY question_id');
        $stmt->execute([$gameId]);
        return $stmt->fetchAll();
    }

    public function hasReceiverSubmitted(int $gameId): bool
    {
        $stmt = Database::get()->prepare('SELECT 1 FROM answers WHERE game_id = ? AND is_creator = 0 LIMIT 1');
        $stmt->execute([$gameId]);
        return (bool) $stmt->fetch();
    }

    public function hasCreatorAnswered(int $gameId): bool
    {
        $stmt = Database::get()->prepare('SELECT 1 FROM answers WHERE game_id = ? AND is_creator = 1 LIMIT 1');
        $stmt->execute([$gameId]);
        return (bool) $stmt->fetch();
    }
}
