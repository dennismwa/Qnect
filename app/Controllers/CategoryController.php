<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers;
use App\Models\Category;
use App\Models\Question;
use App\Models\Setting;

class CategoryController extends BaseController
{
    public function index(): void
    {
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $categoryModel = new Category();
        $categories = $categoryModel->all(true);
        foreach ($categories as &$cat) {
            $cat['question_count'] = $categoryModel->getQuestionCount((int) $cat['id']);
        }
        $this->view('categories/index', [
            'title' => 'Categories',
            'siteName' => $siteName,
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): void
    {
        $categoryModel = new Category();
        $category = $categoryModel->getBySlug($slug);
        if (!$category) {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $questionModel = new Question();
        $questions = $questionModel->getByCategory((int) $category['id']);
        $this->view('categories/show', [
            'title' => Helpers::e($category['name']),
            'siteName' => $siteName,
            'category' => $category,
            'questions' => $questions,
        ]);
    }

    public function addQuestion(string $slug): void
    {
        $categoryModel = new Category();
        $category = $categoryModel->getBySlug($slug);
        if (!$category) {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }
        $setting = new Setting();
        $siteName = $setting->get('site_name') ?: 'Qnect';
        $this->view('categories/add-question', [
            'title' => 'Add a question',
            'siteName' => $siteName,
            'category' => $category,
        ]);
    }

    public function storeQuestion(string $slug): void
    {
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request. Please try again.');
            $this->redirect('/category/' . $slug);
        }
        $categoryModel = new Category();
        $category = $categoryModel->getBySlug($slug);
        if (!$category) {
            Helpers::flash('error', 'Category not found.');
            $this->redirect('/categories');
        }
        $text = trim((string) ($_POST['question_text'] ?? ''));
        if ($text === '') {
            Helpers::flash('error', 'Please enter the question text.');
            Helpers::setOld($_POST);
            $this->redirect('/category/' . $slug . '/add-question');
        }
        $type = (string) ($_POST['question_type'] ?? 'text');
        $allowedTypes = ['text', 'yes_no', 'multiple_choice'];
        if (!in_array($type, $allowedTypes, true)) {
            $type = 'text';
        }
        $options = null;
        if ($type === 'multiple_choice') {
            $optsRaw = trim((string) ($_POST['options'] ?? ''));
            if ($optsRaw !== '') {
                $options = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $optsRaw))));
            }
            if (empty($options)) {
                $options = [];
            }
        }
        $questionModel = new Question();
        $questionModel->create([
            'category_id' => (int) $category['id'],
            'question_text' => $text,
            'question_type' => $type,
            'options' => $options,
            'is_public' => 1,
            'created_by' => $_SESSION['user_id'] ?? null,
            'is_approved' => 1,
        ]);
        Helpers::flash('success', 'Your question was saved and is now available for games.');
        $this->redirect('/category/' . $slug);
    }
}
