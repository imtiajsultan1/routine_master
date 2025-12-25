<?php

declare(strict_types=1);

class TeachersController extends BaseController
{
    private TeacherModel $model;

    public function __construct()
    {
        $this->model = new TeacherModel();
    }

    public function index(): void
    {
        require_admin();
        $teachers = $this->model->all();
        $this->render('admin/teachers/index', [
            'pageTitle' => 'Teachers',
            'teachers' => $teachers,
            'active' => 'teachers',
            'success' => get_flash('success'),
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        require_admin();
        $this->render('admin/teachers/create', [
            'pageTitle' => 'Add Teacher',
            'active' => 'teachers',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/teachers'));
        }
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $email === '') {
            set_flash('error', 'Name and email are required.');
            redirect(url('/admin/teachers/create'));
        }

        $this->model->create([
            'name' => $name,
            'email' => $email,
        ]);

        set_flash('success', 'Teacher created successfully.');
        redirect(url('/admin/teachers'));
    }

    public function edit(): void
    {
        require_admin();
        $id = (int) ($_GET['id'] ?? 0);
        $teacher = $this->model->find($id);
        if (!$teacher) {
            http_response_code(404);
            echo 'Teacher not found.';
            return;
        }
        $this->render('admin/teachers/edit', [
            'pageTitle' => 'Edit Teacher',
            'teacher' => $teacher,
            'active' => 'teachers',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/teachers'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($id <= 0 || $name === '' || $email === '') {
            set_flash('error', 'Name and email are required.');
            redirect(url('/admin/teachers/edit?id=' . $id));
        }

        $this->model->update($id, [
            'name' => $name,
            'email' => $email,
        ]);

        set_flash('success', 'Teacher updated successfully.');
        redirect(url('/admin/teachers'));
    }

    public function delete(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/teachers'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
            set_flash('success', 'Teacher deleted.');
        }
        redirect(url('/admin/teachers'));
    }
}

