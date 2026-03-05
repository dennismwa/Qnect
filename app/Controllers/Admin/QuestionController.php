<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers;
use App\Models\Category;
use App\Models\Question;

class QuestionController extends BaseAdminController
{
    public function index(): void
    {
        $this->requireAdmin();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;
        $model = new Question();
        $perPage = (int) (\App\Config::get('pagination.admin_per_page') ?: 20);
        $questions = $model->listForAdmin($page, $perPage, $categoryId);
        $total = $model->countForAdmin($categoryId);
        $categories = (new Category())->all(false);
        $this->view('admin/questions/index', [
            'title' => 'Questions',
            'questions' => $questions,
            'categories' => $categories,
            'currentCategoryId' => $categoryId,
            'page' => $page,
            'totalPages' => (int) ceil($total / $perPage),
            'total' => $total,
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $categories = (new Category())->all(false);
        $this->view('admin/questions/form', [
            'title' => 'New Question',
            'question' => null,
            'categories' => $categories,
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/questions');
        }
        $data = $this->validatedQuestionData($_POST);
        if (!$data) {
            $this->redirect('/admin/questions/new');
        }
        $model = new Question();
        $model->create($data);
        Helpers::flash('success', 'Question created.');
        $this->redirect('/admin/questions');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $model = new Question();
        $question = $model->getById((int) $id);
        if (!$question) {
            Helpers::flash('error', 'Question not found.');
            $this->redirect('/admin/questions');
        }
        $categories = (new Category())->all(false);
        $this->view('admin/questions/form', [
            'title' => 'Edit Question',
            'question' => $question,
            'categories' => $categories,
        ]);
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/questions');
        }
        $model = new Question();
        $question = $model->getById((int) $id);
        if (!$question) {
            Helpers::flash('error', 'Question not found.');
            $this->redirect('/admin/questions');
        }
        $data = $this->validatedQuestionData($_POST);
        if (!$data) {
            $this->redirect('/admin/questions/' . $id);
        }
        $model->update((int) $id, $data);
        Helpers::flash('success', 'Question updated.');
        $this->redirect('/admin/questions');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/questions');
        }
        $model = new Question();
        $model->delete((int) $id);
        Helpers::flash('success', 'Question deleted.');
        $this->redirect('/admin/questions');
    }

    private function validatedQuestionData(array $post): ?array
    {
        $text = trim((string) ($post['question_text'] ?? ''));
        $categoryId = (int) ($post['category_id'] ?? 0);
        if ($text === '' || $categoryId < 1) {
            Helpers::flash('error', 'Question text and category are required.');
            return null;
        }
        $type = (string) ($post['question_type'] ?? 'text');
        $allowed = ['multiple_choice', 'yes_no', 'scale', 'text', 'emoji', 'multiple'];
        if (!in_array($type, $allowed, true)) {
            $type = 'text';
        }
        $options = null;
        if (isset($post['options']) && is_string($post['options'])) {
            $decoded = json_decode($post['options'], true);
            $options = is_array($decoded) ? $decoded : null;
        }
        if (in_array($type, ['multiple_choice', 'multiple', 'scale'], true) && (!is_array($options) || $options === [])) {
            $options = [];
        }
        return [
            'category_id' => $categoryId,
            'question_text' => $text,
            'question_type' => $type,
            'options' => $options,
            'difficulty' => in_array($post['difficulty'] ?? '', ['easy', 'medium', 'hard'], true) ? $post['difficulty'] : null,
            'is_public' => isset($post['is_public']) ? 1 : 0,
            'is_approved' => isset($post['is_approved']) ? 1 : 0,
        ];
    }
}
