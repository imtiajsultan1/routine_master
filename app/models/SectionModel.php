<?php

declare(strict_types=1);

class SectionModel
{
    public function all(): array
    {
        $stmt = db()->query('SELECT * FROM sections ORDER BY name');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM sections WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = db()->prepare('INSERT INTO sections (name) VALUES (:name)');
        return $stmt->execute([
            'name' => $data['name'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = db()->prepare('UPDATE sections SET name = :name WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM sections WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}

