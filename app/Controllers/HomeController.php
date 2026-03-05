<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config;
use App\Helpers;
use App\Models\Category;
use App\Models\Setting;

class HomeController extends BaseController
{
    public function index(): void
    {
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: Config::get('app.name');
        $metaDescription = $setting->get('meta_description') ?: $setting->get('site_description') ?: 'Play the best couples and friends question game. Get a match score and share anonymously.';
        $metaTitle = $setting->get('meta_title') ?: $siteName . ' - Relationship Question Game & Match Score';
        $categoryModel = new Category();
        $categories = $categoryModel->all(true);
        foreach ($categories as &$cat) {
            $cat['question_count'] = $categoryModel->getQuestionCount((int) $cat['id']);
        }
        $this->view('home/index', [
            'title' => $metaTitle,
            'metaDescription' => $metaDescription,
            'metaTitle' => $metaTitle,
            'siteName' => $siteName,
            'categories' => $categories,
        ]);
    }
}
