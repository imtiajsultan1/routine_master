<?php

declare(strict_types=1);

class PublicController extends BaseController
{
    private SectionModel $sectionModel;
    private TeacherModel $teacherModel;
    private TimeSlotModel $timeSlotModel;
    private ScheduleModel $scheduleModel;

    public function __construct()
    {
        $this->sectionModel = new SectionModel();
        $this->teacherModel = new TeacherModel();
        $this->timeSlotModel = new TimeSlotModel();
        $this->scheduleModel = new ScheduleModel();
    }

    public function home(): void
    {
        $this->render('public/home', [
            'pageTitle' => 'DIU Routine Master',
            'sections' => $this->sectionModel->all(),
            'teachers' => $this->teacherModel->all(),
        ], 'layouts/public');
    }

    public function sectionRoutine(): void
    {
        $sectionId = (int) ($_GET['section_id'] ?? 0);
        $section = $sectionId > 0 ? $this->sectionModel->find($sectionId) : null;
        if (!$section) {
            http_response_code(404);
            echo 'Section not found.';
            return;
        }

        $entries = $this->scheduleModel->getBySection($sectionId);
        $grid = $this->buildGrid($entries);

        $this->render('public/section', [
            'pageTitle' => 'Section Routine',
            'section' => $section,
            'days' => days_list(),
            'timeSlots' => $this->timeSlotModel->all(),
            'grid' => $grid,
        ], 'layouts/public');
    }

    public function teacherRoutine(): void
    {
        $teacherId = (int) ($_GET['teacher_id'] ?? 0);
        $teacher = $teacherId > 0 ? $this->teacherModel->find($teacherId) : null;
        if (!$teacher) {
            http_response_code(404);
            echo 'Teacher not found.';
            return;
        }

        $entries = $this->scheduleModel->getByTeacher($teacherId);
        $grid = $this->buildGrid($entries);

        $this->render('public/teacher', [
            'pageTitle' => 'Teacher Routine',
            'teacher' => $teacher,
            'days' => days_list(),
            'timeSlots' => $this->timeSlotModel->all(),
            'grid' => $grid,
        ], 'layouts/public');
    }

    private function buildGrid(array $entries): array
    {
        $grid = [];
        foreach ($entries as $entry) {
            $day = $entry['day'];
            $slot = (int) $entry['time_slot_id'];
            if (!isset($grid[$day][$slot])) {
                $grid[$day][$slot] = [];
            }
            $grid[$day][$slot][] = $entry;
        }
        return $grid;
    }
}

