<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Analytics;
use App\Models\Category;
use App\Models\Setting;

class DashboardController extends BaseAdminController
{
    public function index(): void
    {
        $this->requireAdmin();
        $siteName = (new Setting())->get('site_name') ?: 'Qnect';
        $analytics = (new Analytics())->getDashboard();
        $this->view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'siteName' => $siteName,
            'analytics' => $analytics,
        ]);
    }
}
