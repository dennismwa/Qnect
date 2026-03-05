<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers;

/**
 * Base controller: session, auth check, view rendering.
 */
abstract class BaseController
{
    protected function view(string $name, array $data = [], string $layout = 'app'): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/views/' . str_replace('.', '/', $name) . '.php';
        if (!is_file($viewPath)) {
            throw new \RuntimeException("View not found: {$name}");
        }
        if ($layout !== '') {
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            $layoutPath = dirname(__DIR__) . '/views/layouts/' . $layout . '.php';
            if (is_file($layoutPath)) {
                require $layoutPath;
                return;
            }
        }
        require $viewPath;
    }

    protected function json(mixed $data, int $status = 200): never
    {
        Helpers::json($data, $status);
    }

    protected function redirect(string $path, int $code = 302): never
    {
        Helpers::redirect(Helpers::url($path), $code);
    }

    protected function requireGuest(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            Helpers::flash('error', 'Please log in to continue.');
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        if (empty($_SESSION['admin_id'])) {
            Helpers::flash('error', 'Access denied.');
            $this->redirect('/admin/login');
        }
    }
}
