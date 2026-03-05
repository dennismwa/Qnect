<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

abstract class BaseAdminController extends BaseController
{
    protected function view(string $name, array $data = [], string $layout = 'admin'): void
    {
        parent::view($name, $data, $layout);
    }
}
