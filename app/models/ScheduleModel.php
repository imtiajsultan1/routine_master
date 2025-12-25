<?php

declare(strict_types=1);

class ScheduleModel
{
    private function dayOrderSql(): string
    {
        return "FIELD(schedule.day, 'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')";
    }

    public function all(): array
    {
        $sql = "SELECT schedule.*, courses.code AS course_code, courses.title AS course_title,
                sections.name AS section_name, teachers.name AS teacher_name, rooms.name AS room_name,
                time_slots.start_time, time_slots.end_time
                FROM schedule
                JOIN courses ON courses.id = schedule.course_id
                JOIN sections ON sections.id = schedule.section_id
                JOIN teachers ON teachers.id = schedule.teacher_id
                JOIN rooms ON rooms.id = schedule.room_id
                JOIN time_slots ON time_slots.id = schedule.time_slot_id
                ORDER BY " . $this->dayOrderSql() . ", time_slots.start_time";
        $stmt = db()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM schedule WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = db()->prepare('INSERT INTO schedule (day, time_slot_id, course_id, section_id, teacher_id, room_id)
                               VALUES (:day, :time_slot_id, :course_id, :section_id, :teacher_id, :room_id)');
        return $stmt->execute([
            'day' => $data['day'],
            'time_slot_id' => $data['time_slot_id'],
            'course_id' => $data['course_id'],
            'section_id' => $data['section_id'],
            'teacher_id' => $data['teacher_id'],
            'room_id' => $data['room_id'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = db()->prepare('UPDATE schedule
            SET day = :day,
                time_slot_id = :time_slot_id,
                course_id = :course_id,
                section_id = :section_id,
                teacher_id = :teacher_id,
                room_id = :room_id
            WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'day' => $data['day'],
            'time_slot_id' => $data['time_slot_id'],
            'course_id' => $data['course_id'],
            'section_id' => $data['section_id'],
            'teacher_id' => $data['teacher_id'],
            'room_id' => $data['room_id'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM schedule WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function hasRoomConflict(string $day, int $timeSlotId, int $roomId, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM schedule WHERE day = :day AND time_slot_id = :time_slot_id AND room_id = :room_id';
        $params = [
            'day' => $day,
            'time_slot_id' => $timeSlotId,
            'room_id' => $roomId,
        ];
        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function hasTeacherConflict(string $day, int $timeSlotId, int $teacherId, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM schedule WHERE day = :day AND time_slot_id = :time_slot_id AND teacher_id = :teacher_id';
        $params = [
            'day' => $day,
            'time_slot_id' => $timeSlotId,
            'teacher_id' => $teacherId,
        ];
        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getBySection(int $sectionId): array
    {
        $sql = "SELECT schedule.*, courses.code AS course_code, sections.name AS section_name,
                rooms.name AS room_name, teachers.name AS teacher_name,
                time_slots.start_time, time_slots.end_time
                FROM schedule
                JOIN courses ON courses.id = schedule.course_id
                JOIN sections ON sections.id = schedule.section_id
                JOIN rooms ON rooms.id = schedule.room_id
                JOIN teachers ON teachers.id = schedule.teacher_id
                JOIN time_slots ON time_slots.id = schedule.time_slot_id
                WHERE schedule.section_id = :section_id
                ORDER BY " . $this->dayOrderSql() . ", time_slots.start_time";
        $stmt = db()->prepare($sql);
        $stmt->execute(['section_id' => $sectionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByTeacher(int $teacherId): array
    {
        $sql = "SELECT schedule.*, courses.code AS course_code, sections.name AS section_name,
                rooms.name AS room_name, teachers.name AS teacher_name,
                time_slots.start_time, time_slots.end_time
                FROM schedule
                JOIN courses ON courses.id = schedule.course_id
                JOIN sections ON sections.id = schedule.section_id
                JOIN rooms ON rooms.id = schedule.room_id
                JOIN teachers ON teachers.id = schedule.teacher_id
                JOIN time_slots ON time_slots.id = schedule.time_slot_id
                WHERE schedule.teacher_id = :teacher_id
                ORDER BY " . $this->dayOrderSql() . ", time_slots.start_time";
        $stmt = db()->prepare($sql);
        $stmt->execute(['teacher_id' => $teacherId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

