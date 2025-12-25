<?php

declare(strict_types=1);

class TimeSlotModel
{
    public function all(): array
    {
        $stmt = db()->query('SELECT * FROM time_slots ORDER BY start_time');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM time_slots WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = db()->prepare('INSERT INTO time_slots (start_time, end_time) VALUES (:start_time, :end_time)');
        return $stmt->execute([
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = db()->prepare('UPDATE time_slots SET start_time = :start_time, end_time = :end_time WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM time_slots WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}

