<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers;
use App\Models\Category;

class CategoryController extends BaseAdminController
{
    public function index(): void
    {
        $this->requireAdmin();
        $model = new Category();
        $categories = $model->all(false);
        foreach ($categories as &$c) {
            $c['question_count'] = $model->getQuestionCount((int) $c['id']);
        }
        $this->view('admin/categories/index', [
            'title' => 'Categories',
            'categories' => $categories,
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->view('admin/categories/form', [
            'title' => 'New Category',
            'category' => null,
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/categories');
        }
        $data = $this->validatedCategoryData($_POST);
        if (!$data) {
            $this->redirect('/admin/categories/new');
        }
        $model = new Category();
        $model->create($data);
        Helpers::flash('success', 'Category created.');
        $this->redirect('/admin/categories');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $model = new Category();
        $category = $model->getById((int) $id);
        if (!$category) {
            Helpers::flash('error', 'Category not found.');
            $this->redirect('/admin/categories');
        }
        $this->view('admin/categories/form', [
            'title' => 'Edit Category',
            'category' => $category,
        ]);
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/categories');
        }
        $model = new Category();
        $category = $model->getById((int) $id);
        if (!$category) {
            Helpers::flash('error', 'Category not found.');
            $this->redirect('/admin/categories');
        }
        $data = $this->validatedCategoryData($_POST);
        if (!$data) {
            $this->redirect('/admin/categories/' . $id);
        }
        $model->update((int) $id, $data);
        Helpers::flash('success', 'Category updated.');
        $this->redirect('/admin/categories');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/categories');
        }
        $model = new Category();
        $model->delete((int) $id);
        Helpers::flash('success', 'Category deleted.');
        $this->redirect('/admin/categories');
    }

    private function validatedCategoryData(array $post): ?array
    {
        $name = trim((string) ($post['name'] ?? ''));
        if ($name === '') {
            Helpers::flash('error', 'Name is required.');
            return null;
        }
        $slug = trim((string) ($post['slug'] ?? ''));
        if ($slug === '') {
            $slug = Helpers::slug($name);
        } else {
            $slug = Helpers::slug($slug);
        }
        if ($slug === '') {
            $slug = 'category-' . time();
        }
        return [
            'name' => $name,
            'slug' => $slug,
            'description' => trim((string) ($post['description'] ?? '')),
            'icon' => trim((string) ($post['icon'] ?? '')),
            'sort_order' => (int) ($post['sort_order'] ?? 0),
            'is_active' => isset($post['is_active']) ? 1 : 0,
        ];
    }
}
