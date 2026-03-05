<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers;
use App\Models\Setting;

class SettingsController extends BaseAdminController
{
    public function index(): void
    {
        $this->requireAdmin();
        $setting = new Setting();
        $settings = $setting->all();
        $this->view('admin/settings/index', [
            'title' => 'Settings',
            'settings' => $settings,
        ]);
    }

    public function save(): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/settings');
        }
        $setting = new Setting();
        $keys = ['site_name', 'site_description', 'meta_title', 'meta_description', 'logo_path', 'favicon_path', 'og_image', 'pwa_enabled', 'confession_enabled', 'max_questions_per_game', 'min_questions_per_game'];
        foreach ($keys as $key) {
            if (array_key_exists($key, $_POST)) {
                $setting->set($key, trim((string) $_POST[$key]));
            }
        }
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $path = $this->handleUpload($_FILES['logo'], 'logo');
            if ($path) {
                $setting->set('logo_path', $path);
            }
        }
        if (!empty($_POST['remove_logo'])) {
            $setting->set('logo_path', '');
        }
        if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
            $path = $this->handleUpload($_FILES['favicon'], 'favicon');
            if ($path) {
                $setting->set('favicon_path', $path);
            }
        }
        Helpers::flash('success', 'Settings saved.');
        $this->redirect('/admin/settings');
    }

    private function handleUpload(array $file, string $prefix): ?string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/x-icon'];
        if (!in_array($file['type'] ?? '', $allowed, true)) {
            return null;
        }
        $dir = dirname(__DIR__, 2) . '/uploads';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'png';
        $name = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $path = $dir . '/' . $name;
        if (move_uploaded_file($file['tmp_name'], $path)) {
            return 'uploads/' . $name;
        }
        return null;
    }
}
