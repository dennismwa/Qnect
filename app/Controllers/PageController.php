<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;

class PageController extends BaseController
{
    public function privacy(): void
    {
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $this->view('pages/privacy', [
            'title' => 'Privacy Policy',
            'siteName' => $siteName,
        ]);
    }

    public function terms(): void
    {
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $this->view('pages/terms', [
            'title' => 'Terms of Service',
            'siteName' => $siteName,
        ]);
    }
}
