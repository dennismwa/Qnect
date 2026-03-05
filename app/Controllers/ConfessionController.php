<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config;
use App\Helpers;
use App\Models\Confession;
use App\Models\ConfessionLink;
use App\Models\Setting;

class ConfessionController extends BaseController
{
    public function index(): void
    {
        $setting = new Setting();
        $confessionEnabled = $setting->get('confession_enabled') !== '0';
        if (!$confessionEnabled) {
            Helpers::flash('error', 'Confession feature is currently disabled.');
            $this->redirect('/confession');
        }
        $siteName = $setting->get('site_name') ?: Config::get('app.name');
        $linkUrl = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Helpers::csrfVerify()) {
                Helpers::flash('error', 'Invalid request. Please try again.');
                $this->redirect('/confession');
            }
            try {
                $title = trim((string) ($_POST['title'] ?? ''));
                $slug = (new ConfessionLink())->create($_SESSION['user_id'] ?? null, $title !== '' ? $title : null);
                $linkUrl = Helpers::absoluteUrl("/confession/{$slug}");
                Helpers::flash('confession_link', $linkUrl);
                Helpers::flash('success', 'Your confession link was created.');
                $this->redirect('/confession?generated=' . urlencode($slug));
            } catch (\Throwable $e) {
                Helpers::flash('error', 'Could not create link. Please try again.');
                if (Config::get('app.debug')) {
                    Helpers::flash('error', 'Could not create link: ' . $e->getMessage());
                }
                $this->redirect('/confession');
            }
        }

        if ($linkUrl === null) {
            $linkUrl = Helpers::flash('confession_link');
        }
        if ($linkUrl === null && !empty($_GET['generated'])) {
            $slug = trim((string) $_GET['generated']);
            if ($slug !== '') {
                $link = (new ConfessionLink())->getBySlug($slug);
                if ($link) {
                    $linkUrl = Helpers::absoluteUrl("/confession/{$slug}");
                }
            }
        }

        $this->view('confession/index', [
            'title' => 'Anonymous Confession Link',
            'siteName' => $siteName,
            'linkUrl' => $linkUrl,
        ]);
    }

    public function inbox(string $slug): void
    {
        $linkModel = new ConfessionLink();
        $link = $linkModel->getBySlug($slug);
        if (!$link) {
            Helpers::flash('error', 'Invalid confession link.');
            $this->redirect('/confession');
        }
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: Config::get('app.name');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Helpers::csrfVerify()) {
            $this->handleSend($link, $slug);
        }
        $confessionModel = new Confession();
        $messages = $confessionModel->getByLinkId((int) $link['id']);
        $this->view('confession/inbox', [
            'title' => 'Send Anonymous Message',
            'siteName' => $siteName,
            'link' => $link,
            'slug' => $slug,
            'messages' => $messages,
        ]);
    }

    private function handleSend(array $link, string $slug): void
    {
        $setting = new Setting();
        if ($setting->get('confession_enabled') === '0') {
            Helpers::flash('error', 'Confessions are disabled.');
            $this->redirect("/confession/{$slug}");
        }
        $rateLimit = (int) (Config::get('security.rate_limit_confessions') ?: 5);
        $window = (int) (Config::get('security.rate_limit_window') ?: 3600);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ipHash = $ip !== '' ? hash('sha256', $ip . (Config::get('app.url') ?? '')) : null;
        $key = 'confession_count_' . $slug;
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'since' => time()];
        }
        $s = &$_SESSION[$key];
        if (time() - $s['since'] > $window) {
            $s = ['count' => 0, 'since' => time()];
        }
        if ($s['count'] >= $rateLimit) {
            Helpers::flash('error', 'Too many messages. Please try again later.');
            $this->redirect("/confession/{$slug}");
        }
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($message === '') {
            Helpers::flash('error', 'Please enter a message.');
            $this->redirect("/confession/{$slug}");
        }
        $message = mb_substr($message, 0, 2000);
        $emoji = isset($_POST['emoji']) ? mb_substr(trim((string) $_POST['emoji']), 0, 20) : null;
        $mediaPath = $this->handleConfessionMediaUpload($slug);
        $confessionModel = new Confession();
        $confessionModel->add((int) $link['id'], $message, $emoji, $ipHash, $mediaPath);
        $confessionModel->recordAnalytics();
        $s['count']++;
        Helpers::flash('success', 'Your anonymous message was sent.');
        $this->redirect("/confession/{$slug}");
    }

    private function handleConfessionMediaUpload(string $slug): ?string
    {
        if (empty($_FILES['media']) || $_FILES['media']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $file = $_FILES['media'];
        $allowedImages = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $allowedVideos = ['video/mp4', 'video/webm', 'video/quicktime'];
        $maxImageSize = 5 * 1024 * 1024;   // 5MB
        $maxVideoSize = 10 * 1024 * 1024;  // 10MB
        $mime = @mime_content_type($file['tmp_name']) ?: ($file['type'] ?? '');
        $size = (int) $file['size'];
        $isImage = in_array($mime, $allowedImages, true);
        $isVideo = in_array($mime, $allowedVideos, true);
        if (!$isImage && !$isVideo) {
            return null;
        }
        if ($isImage && $size > $maxImageSize) {
            Helpers::flash('error', 'Image must not exceed 5MB.');
            $this->redirect("/confession/{$slug}");
        }
        if ($isVideo && $size > $maxVideoSize) {
            Helpers::flash('error', 'Video must not exceed 10MB.');
            $this->redirect("/confession/{$slug}");
        }
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (empty($ext)) {
            $ext = $isImage ? 'jpg' : 'mp4';
        }
        $ext = preg_replace('/[^a-z0-9]/i', '', $ext) ?: 'bin';
        $dir = dirname(__DIR__, 2) . '/uploads/confessions';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        $path = $dir . '/' . $name;
        if (move_uploaded_file($file['tmp_name'], $path)) {
            return 'uploads/confessions/' . $name;
        }
        return null;
    }
}
