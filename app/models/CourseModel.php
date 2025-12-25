<?php

declare(strict_types=1);

class CourseModel
{
    public function all(): array
    {
        $stmt = db()->query('SELECT * FROM courses ORDER BY code');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM courses WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = db()->prepare('INSERT INTO courses (code, title) VALUES (:code, :title)');
        return $stmt->execute([
            'code' => $data['code'],
            'title' => $data['title'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = db()->prepare('UPDATE courses SET code = :code, title = :title WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'code' => $data['code'],
            'title' => $data['title'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM courses WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}

