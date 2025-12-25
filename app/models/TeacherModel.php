<?php

declare(strict_types=1);

class TeacherModel
{
    public function all(): array
    {
        $stmt = db()->query('SELECT * FROM teachers ORDER BY name');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM teachers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = db()->prepare('INSERT INTO teachers (name, email) VALUES (:name, :email)');
        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = db()->prepare('UPDATE teachers SET name = :name, email = :email WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM teachers WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}

