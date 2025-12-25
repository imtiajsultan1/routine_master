<?php

declare(strict_types=1);

class AdminModel
{
    public function findByUsername(string $username): ?array
    {
        $stmt = db()->prepare('SELECT * FROM admins WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        return $admin ?: null;
    }
}

