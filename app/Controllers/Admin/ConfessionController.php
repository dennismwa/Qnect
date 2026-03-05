<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers;
use App\Models\Confession;

class ConfessionController extends BaseAdminController
{
    public function index(): void
    {
        $this->requireAdmin();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 50;
        $model = new Confession();
        $confessions = $model->listForAdmin($page, $perPage);
        $unapprovedCount = $model->countUnapproved();
        $this->view('admin/confessions/index', [
            'title' => 'Confessions',
            'confessions' => $confessions,
            'unapprovedCount' => $unapprovedCount,
            'page' => $page,
        ]);
    }

    public function approve(string $id): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/confessions');
        }
        (new Confession())->approve((int) $id);
        Helpers::flash('success', 'Confession approved.');
        $this->redirect('/admin/confessions');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/confessions');
        }
        (new Confession())->delete((int) $id);
        Helpers::flash('success', 'Confession deleted.');
        $this->redirect('/admin/confessions');
    }
}
