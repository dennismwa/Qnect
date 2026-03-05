<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers;
use App\Models\User;

class AuthController extends BaseController
{
    public function loginForm(): void
    {
        $this->requireGuest();
        $siteName = (new \App\Models\Setting())->get('site_name') ?: 'Qnect';
        $this->view('auth/login', [
            'title' => 'Log in',
            'siteName' => $siteName,
        ]);
    }

    public function login(): void
    {
        $this->requireGuest();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/login');
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $userModel = new User();
        $user = $userModel->verifyPassword($email, $password);
        if (!$user) {
            Helpers::flash('error', 'Invalid email or password.');
            Helpers::setOld(['email' => $email]);
            $this->redirect('/login');
        }
        $_SESSION['user_id'] = $user['id'];
        Helpers::flash('success', 'Welcome back!');
        $this->redirect('/dashboard');
    }

    public function registerForm(): void
    {
        $this->requireGuest();
        $siteName = (new \App\Models\Setting())->get('site_name') ?: 'Qnect';
        $this->view('auth/register', [
            'title' => 'Register',
            'siteName' => $siteName,
        ]);
    }

    public function register(): void
    {
        $this->requireGuest();
        if (!Helpers::csrfVerify()) {
            Helpers::flash('error', 'Invalid request.');
            $this->redirect('/register');
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $name = trim((string) ($_POST['name'] ?? ''));
        $minLen = (int) (\App\Config::get('security.password_min_length') ?: 8);
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Helpers::flash('error', 'Please enter a valid email.');
            Helpers::setOld($_POST);
            $this->redirect('/register');
        }
        if (strlen($password) < $minLen) {
            Helpers::flash('error', "Password must be at least $minLen characters.");
            Helpers::setOld($_POST);
            $this->redirect('/register');
        }
        $userModel = new User();
        if ($userModel->getByEmail($email)) {
            Helpers::flash('error', 'An account with this email already exists.');
            Helpers::setOld($_POST);
            $this->redirect('/register');
        }
        $userModel->create($email, $password, $name ?: null);
        Helpers::flash('success', 'Account created. Please log in.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        unset($_SESSION['user_id']);
        Helpers::flash('success', 'You have been logged out.');
        $this->redirect('/');
    }
}
