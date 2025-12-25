<?php

declare(strict_types=1);

class RoomsController extends BaseController
{
    private RoomModel $model;

    public function __construct()
    {
        $this->model = new RoomModel();
    }

    public function index(): void
    {
        require_admin();
        $rooms = $this->model->all();
        $this->render('admin/rooms/index', [
            'pageTitle' => 'Rooms',
            'rooms' => $rooms,
            'active' => 'rooms',
            'success' => get_flash('success'),
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        require_admin();
        $this->render('admin/rooms/create', [
            'pageTitle' => 'Add Room',
            'active' => 'rooms',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/rooms'));
        }
        $name = trim($_POST['name'] ?? '');

        if ($name === '') {
            set_flash('error', 'Room name is required.');
            redirect(url('/admin/rooms/create'));
        }

        $this->model->create([
            'name' => $name,
        ]);

        set_flash('success', 'Room created successfully.');
        redirect(url('/admin/rooms'));
    }

    public function edit(): void
    {
        require_admin();
        $id = (int) ($_GET['id'] ?? 0);
        $room = $this->model->find($id);
        if (!$room) {
            http_response_code(404);
            echo 'Room not found.';
            return;
        }
        $this->render('admin/rooms/edit', [
            'pageTitle' => 'Edit Room',
            'room' => $room,
            'active' => 'rooms',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/rooms'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');

        if ($id <= 0 || $name === '') {
            set_flash('error', 'Room name is required.');
            redirect(url('/admin/rooms/edit?id=' . $id));
        }

        $this->model->update($id, [
            'name' => $name,
        ]);

        set_flash('success', 'Room updated successfully.');
        redirect(url('/admin/rooms'));
    }

    public function delete(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/rooms'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
            set_flash('success', 'Room deleted.');
        }
        redirect(url('/admin/rooms'));
    }
}

