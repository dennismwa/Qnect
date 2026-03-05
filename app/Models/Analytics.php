<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Analytics
{
    public function getDashboard(): array
    {
        $empty = [
            'total_games' => 0,
            'total_responses' => 0,
            'total_confessions' => 0,
            'last_30_games' => 0,
            'last_30_responses' => 0,
            'last_30_confessions' => 0,
            'top_category_id' => null,
            'top_category_name' => null,
            'daily' => [],
        ];
        try {
            $pdo = Database::get();
        } catch (\Throwable $e) {
            return $empty;
        }
        try {
            $totalGames = (int) $pdo->query('SELECT COUNT(*) FROM games')->fetchColumn();
            $totalResponses = (int) $pdo->query('SELECT COUNT(*) FROM answers WHERE is_creator = 0')->fetchColumn();
            $totalConfessions = (int) $pdo->query('SELECT COUNT(*) FROM confessions')->fetchColumn();
        } catch (\Throwable $e) {
            return $empty;
        }
        try {
            $stmt = $pdo->query('SELECT SUM(games_created) as g, SUM(responses_submitted) as r, SUM(confessions_sent) as c FROM analytics WHERE date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)');
            $row = $stmt->fetch();
            $last30Games = (int) ($row['g'] ?? 0);
            $last30Responses = (int) ($row['r'] ?? 0);
            $last30Confessions = (int) ($row['c'] ?? 0);
        } catch (\Throwable $e) {
            $last30Games = $last30Responses = $last30Confessions = 0;
        }
        $topCategoryId = null;
        $topCategoryName = null;
        try {
            $stmt = $pdo->query('SELECT category_id, COUNT(*) as cnt FROM game_questions gq JOIN games g ON gq.game_id = g.id GROUP BY category_id ORDER BY cnt DESC LIMIT 1');
            $topCategory = $stmt->fetch();
            if ($topCategory) {
                $topCategoryId = (int) $topCategory['category_id'];
                $cat = (new Category())->getById($topCategoryId);
                $topCategoryName = $cat['name'] ?? null;
            }
        } catch (\Throwable $e) {
            // ignore
        }
        $daily = [];
        try {
            $stmt = $pdo->query('SELECT date, games_created, responses_submitted, confessions_sent FROM analytics WHERE date >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) ORDER BY date ASC');
            $daily = $stmt->fetchAll();
        } catch (\Throwable $e) {
            // ignore
        }
        return [
            'total_games' => $totalGames,
            'total_responses' => $totalResponses,
            'total_confessions' => $totalConfessions,
            'last_30_games' => $last30Games,
            'last_30_responses' => $last30Responses,
            'last_30_confessions' => $last30Confessions,
            'top_category_id' => $topCategoryId,
            'top_category_name' => $topCategoryName,
            'daily' => $daily,
        ];
    }
}
