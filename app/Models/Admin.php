<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Admin
{
    public function getByEmail(string $email): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM admin WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function verifyPassword(string $email, string $password): ?array
    {
        $admin = $this->getByEmail($email);
        if (!$admin || !password_verify($password, $admin['password'])) {
            return null;
        }
        unset($admin['password']);
        return $admin;
    }
}
