<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Game;
use App\Models\Answer;
use App\Models\ConfessionLink;
use App\Models\Confession;
use App\Models\Setting;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $userId = (int) $_SESSION['user_id'];
        $siteName = (new Setting())->get('site_name') ?: 'Qnect';
        $gameModel = new Game();
        $answerModel = new Answer();
        $confessionLinkModel = new ConfessionLink();
        $confessionModel = new Confession();

        $myGames = $gameModel->getByCreatorId($userId);
        foreach ($myGames as &$g) {
            $g['has_response'] = $answerModel->hasReceiverSubmitted((int) $g['id']);
        }
        unset($g);

        $myConfessionLinks = $confessionLinkModel->getByUserId($userId);
        foreach ($myConfessionLinks as &$cl) {
            $cl['message_count'] = $confessionModel->countByLinkId((int) $cl['id']);
        }
        unset($cl);

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'siteName' => $siteName,
            'user' => (new \App\Models\User())->getById($userId),
            'myGames' => $myGames,
            'myConfessionLinks' => $myConfessionLinks,
        ]);
    }
}
