<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config;
use App\Helpers;

class ErrorController extends BaseController
{
    public function notFound(): void
    {
        $siteName = Config::get('app.name', 'Qnect');
        try {
            $setting = new \App\Models\Setting();
            $sn = $setting->get('site_name');
            if ($sn !== null && $sn !== '') {
                $siteName = $sn;
            }
        } catch (\Throwable $e) {
            // use default when DB not ready
        }
        $this->view('errors/404', [
            'title' => 'Page Not Found',
            'siteName' => $siteName,
        ]);
    }
}
