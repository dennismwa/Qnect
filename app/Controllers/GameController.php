<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers;
use App\Models\Category;
use App\Models\Game;
use App\Models\Question;
use App\Models\Setting;

class GameController extends BaseController
{
    public function create(): void
    {
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $categoryModel = new Category();
        $categories = $categoryModel->all(true);
        foreach ($categories as &$c) {
            $c['question_count'] = $categoryModel->getQuestionCount((int) $c['id']);
        }
        $minQ = 1;
        $maxQ = 100;
        $this->view('games/create', [
            'title' => 'Create Game',
            'siteName' => $siteName,
            'categories' => $categories,
            'minQuestions' => $minQ,
            'maxQuestions' => $maxQ,
        ]);
    }

    public function store(): void
    {
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/create');
        }
        $questionIds = $_POST['question_ids'] ?? [];
        if (!is_array($questionIds)) {
            $questionIds = [];
        }
        $questionIds = array_map('intval', array_filter($questionIds));
        if (count($questionIds) < 1) {
            Helpers::flash('error', 'Please select at least one question.');
            Helpers::setOld($_POST);
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/create');
        }
        $creatorName = isset($_POST['creator_name']) ? trim((string) $_POST['creator_name']) : null;
        $allowAnonymous = isset($_POST['allow_anonymous']) ? 1 : 0;
        $requireName = isset($_POST['require_name']) ? 1 : 0;
        $confessionMode = isset($_POST['confession_mode']) ? 1 : 0;
        $creatorId = $_SESSION['user_id'] ?? null;
        $gameModel = new Game();
        $token = $gameModel->create([
            'creator_id' => $creatorId ? (int) $creatorId : null,
            'creator_name' => $creatorName,
            'question_ids' => $questionIds,
            'allow_anonymous' => $allowAnonymous,
            'require_name' => $requireName,
            'confession_mode' => $confessionMode,
        ]);
        $gameModel->recordAnalytics('game');
        $gameUrl = Helpers::absoluteUrl("/play/{$token}");
        Helpers::flash('game_created', $gameUrl);
        $this->redirect("/play/{$token}");
    }

    public function play(string $token): void
    {
        $gameModel = new Game();
        $game = $gameModel->getByToken($token);
        if (!$game) {
            Helpers::flash('error', 'Game not found.');
            $this->redirect('/');
        }
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $questions = $gameModel->getQuestions($token);
        if (empty($questions)) {
            Helpers::flash('error', 'No questions in this game.');
            $this->redirect('/');
        }
        $answerModel = new \App\Models\Answer();
        $alreadySubmitted = $answerModel->hasReceiverSubmitted((int) $game['id']);
        if ($alreadySubmitted) {
            $this->redirect("/results/{$token}");
        }
        $creatorAnswers = $game['creator_answers'] ?? [];
        $this->view('games/play', [
            'title' => 'Answer Questions',
            'siteName' => $siteName,
            'game' => $game,
            'questions' => $questions,
            'creatorAnswers' => $creatorAnswers,
            'token' => $token,
        ]);
    }

    public function submit(string $token): void
    {
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect("/play/{$token}");
        }
        $gameModel = new Game();
        $game = $gameModel->getByToken($token);
        if (!$game) {
            Helpers::flash('error', 'Game not found.');
            $this->redirect('/');
        }
        $answerModel = new \App\Models\Answer();
        if ($answerModel->hasReceiverSubmitted((int) $game['id'])) {
            $this->redirect("/results/{$token}");
        }
        $questions = $gameModel->getQuestions($token);
        $responderName = null;
        if (!empty($game['require_name'])) {
            $responderName = trim((string) ($_POST['responder_name'] ?? ''));
            if ($responderName === '' && empty($game['allow_anonymous'])) {
                Helpers::flash('error', 'Please enter your name.');
                $this->redirect("/play/{$token}");
            }
        } elseif (!empty($game['allow_anonymous']) && isset($_POST['responder_name'])) {
            $responderName = trim((string) $_POST['responder_name']);
        }
        $gameId = (int) $game['id'];
        foreach ($questions as $q) {
            $qid = (int) $q['id'];
            $key = 'answer_' . $qid;
            $value = $_POST[$key] ?? '';
            if (is_array($value)) {
                $value = json_encode($value);
            }
            if ((string) $value !== '') {
                $answerModel->save($gameId, $qid, (string) $value, $responderName, false);
            }
        }
        $gameModel->recordAnalytics('response');
        $this->redirect("/results/{$token}");
    }

    public function results(string $token): void
    {
        $gameModel = new Game();
        $game = $gameModel->getByToken($token);
        if (!$game) {
            Helpers::flash('error', 'Game not found.');
            $this->redirect('/');
        }
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $answerModel = new \App\Models\Answer();
        $creatorAnswersRaw = $answerModel->getByGame((int) $game['id'], true);
        $receiverAnswersRaw = $answerModel->getReceiverAnswersByGame((int) $game['id']);
        $creatorAnswers = [];
        foreach ($creatorAnswersRaw as $a) {
            $creatorAnswers[(int) $a['question_id']] = $a['answer_value'];
        }
        $receiverAnswers = [];
        foreach ($receiverAnswersRaw as $a) {
            $receiverAnswers[(int) $a['question_id']] = $a['answer_value'];
        }
        $questions = $gameModel->getQuestions($token);
        $matchResult = null;
        if (!empty($creatorAnswers) && !empty($receiverAnswers)) {
            $matchResult = \App\MatchScore::calculate($creatorAnswers, $receiverAnswers);
        }
        $this->view('games/results', [
            'title' => 'Results',
            'siteName' => $siteName,
            'game' => $game,
            'questions' => $questions,
            'creatorAnswers' => $creatorAnswers,
            'receiverAnswers' => $receiverAnswers,
            'matchResult' => $matchResult,
            'token' => $token,
        ]);
    }
}
