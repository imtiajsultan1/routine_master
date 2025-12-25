<?php

declare(strict_types=1);

class ScheduleController extends BaseController
{
    private ScheduleModel $scheduleModel;
    private CourseModel $courseModel;
    private SectionModel $sectionModel;
    private TeacherModel $teacherModel;
    private RoomModel $roomModel;
    private TimeSlotModel $timeSlotModel;

    public function __construct()
    {
        $this->scheduleModel = new ScheduleModel();
        $this->courseModel = new CourseModel();
        $this->sectionModel = new SectionModel();
        $this->teacherModel = new TeacherModel();
        $this->roomModel = new RoomModel();
        $this->timeSlotModel = new TimeSlotModel();
    }

    public function index(): void
    {
        require_admin();
        $schedules = $this->scheduleModel->all();
        $this->render('admin/schedule/index', [
            'pageTitle' => 'Schedule',
            'schedules' => $schedules,
            'active' => 'schedule',
            'success' => get_flash('success'),
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        require_admin();
        $this->render('admin/schedule/create', [
            'pageTitle' => 'Add Schedule Entry',
            'days' => days_list(),
            'courses' => $this->courseModel->all(),
            'sections' => $this->sectionModel->all(),
            'teachers' => $this->teacherModel->all(),
            'rooms' => $this->roomModel->all(),
            'timeSlots' => $this->timeSlotModel->all(),
            'active' => 'schedule',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/schedule'));
        }

        $data = $this->collectSchedulePayload($_POST);
        if ($data['invalid']) {
            set_flash('error', 'All fields are required.');
            redirect(url('/admin/schedule/create'));
        }

        if ($this->scheduleModel->hasRoomConflict($data['day'], $data['time_slot_id'], $data['room_id'])) {
            set_flash('error', 'Room conflict: another class is already scheduled in that room at the same time.');
            redirect(url('/admin/schedule/create'));
        }

        if ($this->scheduleModel->hasTeacherConflict($data['day'], $data['time_slot_id'], $data['teacher_id'])) {
            set_flash('error', 'Teacher conflict: the selected teacher is already assigned at that time.');
            redirect(url('/admin/schedule/create'));
        }

        $this->scheduleModel->create($data);
        sendTeacherNotification([
            'teacher_id' => $data['teacher_id'],
            'schedule_day' => $data['day'],
        ]);
        set_flash('success', 'Schedule entry created successfully.');
        redirect(url('/admin/schedule'));
    }

    public function edit(): void
    {
        require_admin();
        $id = (int) ($_GET['id'] ?? 0);
        $entry = $this->scheduleModel->find($id);
        if (!$entry) {
            http_response_code(404);
            echo 'Schedule entry not found.';
            return;
        }
        $this->render('admin/schedule/edit', [
            'pageTitle' => 'Edit Schedule Entry',
            'entry' => $entry,
            'days' => days_list(),
            'courses' => $this->courseModel->all(),
            'sections' => $this->sectionModel->all(),
            'teachers' => $this->teacherModel->all(),
            'rooms' => $this->roomModel->all(),
            'timeSlots' => $this->timeSlotModel->all(),
            'active' => 'schedule',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/schedule'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $data = $this->collectSchedulePayload($_POST);
        if ($id <= 0 || $data['invalid']) {
            set_flash('error', 'All fields are required.');
            redirect(url('/admin/schedule/edit?id=' . $id));
        }

        if ($this->scheduleModel->hasRoomConflict($data['day'], $data['time_slot_id'], $data['room_id'], $id)) {
            set_flash('error', 'Room conflict: another class is already scheduled in that room at the same time.');
            redirect(url('/admin/schedule/edit?id=' . $id));
        }

        if ($this->scheduleModel->hasTeacherConflict($data['day'], $data['time_slot_id'], $data['teacher_id'], $id)) {
            set_flash('error', 'Teacher conflict: the selected teacher is already assigned at that time.');
            redirect(url('/admin/schedule/edit?id=' . $id));
        }

        $this->scheduleModel->update($id, $data);
        set_flash('success', 'Schedule entry updated successfully.');
        redirect(url('/admin/schedule'));
    }

    public function delete(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/schedule'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->scheduleModel->delete($id);
            set_flash('success', 'Schedule entry deleted.');
        }
        redirect(url('/admin/schedule'));
    }

    private function collectSchedulePayload(array $input): array
    {
        $data = [
            'day' => trim($input['day'] ?? ''),
            'time_slot_id' => (int) ($input['time_slot_id'] ?? 0),
            'course_id' => (int) ($input['course_id'] ?? 0),
            'section_id' => (int) ($input['section_id'] ?? 0),
            'teacher_id' => (int) ($input['teacher_id'] ?? 0),
            'room_id' => (int) ($input['room_id'] ?? 0),
        ];

        $data['invalid'] = $data['day'] === ''
            || $data['time_slot_id'] <= 0
            || $data['course_id'] <= 0
            || $data['section_id'] <= 0
            || $data['teacher_id'] <= 0
            || $data['room_id'] <= 0;

        return $data;
    }
}

