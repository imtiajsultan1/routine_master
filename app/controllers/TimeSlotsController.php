<?php

declare(strict_types=1);

class TimeSlotsController extends BaseController
{
    private TimeSlotModel $model;

    public function __construct()
    {
        $this->model = new TimeSlotModel();
    }

    public function index(): void
    {
        require_admin();
        $timeSlots = $this->model->all();
        $this->render('admin/timeslots/index', [
            'pageTitle' => 'Time Slots',
            'timeSlots' => $timeSlots,
            'active' => 'time_slots',
            'success' => get_flash('success'),
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        require_admin();
        $this->render('admin/timeslots/create', [
            'pageTitle' => 'Add Time Slot',
            'active' => 'time_slots',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/time-slots'));
        }
        $start = trim($_POST['start_time'] ?? '');
        $end = trim($_POST['end_time'] ?? '');

        if ($start === '' || $end === '') {
            set_flash('error', 'Start and end times are required.');
            redirect(url('/admin/time-slots/create'));
        }

        $this->model->create([
            'start_time' => $start,
            'end_time' => $end,
        ]);

        set_flash('success', 'Time slot created successfully.');
        redirect(url('/admin/time-slots'));
    }

    public function edit(): void
    {
        require_admin();
        $id = (int) ($_GET['id'] ?? 0);
        $timeSlot = $this->model->find($id);
        if (!$timeSlot) {
            http_response_code(404);
            echo 'Time slot not found.';
            return;
        }
        $this->render('admin/timeslots/edit', [
            'pageTitle' => 'Edit Time Slot',
            'timeSlot' => $timeSlot,
            'active' => 'time_slots',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/time-slots'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $start = trim($_POST['start_time'] ?? '');
        $end = trim($_POST['end_time'] ?? '');

        if ($id <= 0 || $start === '' || $end === '') {
            set_flash('error', 'Start and end times are required.');
            redirect(url('/admin/time-slots/edit?id=' . $id));
        }

        $this->model->update($id, [
            'start_time' => $start,
            'end_time' => $end,
        ]);

        set_flash('success', 'Time slot updated successfully.');
        redirect(url('/admin/time-slots'));
    }

    public function delete(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/time-slots'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
            set_flash('success', 'Time slot deleted.');
        }
        redirect(url('/admin/time-slots'));
    }
}

