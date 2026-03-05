<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers;
use App\Models\Admin as AdminModel;

class AuthController extends BaseAdminController
{
    public function loginForm(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            $this->redirect('/admin');
        }
        $this->view('admin/auth/login', [
            'title' => 'Admin Login',
        ]);
    }

    public function login(): void
    {
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/admin/login');
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $model = new AdminModel();
        $admin = $model->verifyPassword($email, $password);
        if (!$admin) {
            Helpers::flash('error', 'Invalid credentials.');
            $this->redirect('/admin/login');
        }
        $_SESSION['admin_id'] = $admin['id'];
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        unset($_SESSION['admin_id']);
        $this->redirect('/admin/login');
    }
}
