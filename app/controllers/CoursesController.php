<?php

declare(strict_types=1);

class CoursesController extends BaseController
{
    private CourseModel $model;

    public function __construct()
    {
        $this->model = new CourseModel();
    }

    public function index(): void
    {
        require_admin();
        $courses = $this->model->all();
        $this->render('admin/courses/index', [
            'pageTitle' => 'Courses',
            'courses' => $courses,
            'active' => 'courses',
            'success' => get_flash('success'),
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        require_admin();
        $this->render('admin/courses/create', [
            'pageTitle' => 'Add Course',
            'active' => 'courses',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/courses'));
        }
        $code = trim($_POST['code'] ?? '');
        $title = trim($_POST['title'] ?? '');

        if ($code === '' || $title === '') {
            set_flash('error', 'Course code and title are required.');
            redirect(url('/admin/courses/create'));
        }

        $this->model->create([
            'code' => $code,
            'title' => $title,
        ]);

        set_flash('success', 'Course created successfully.');
        redirect(url('/admin/courses'));
    }

    public function edit(): void
    {
        require_admin();
        $id = (int) ($_GET['id'] ?? 0);
        $course = $this->model->find($id);
        if (!$course) {
            http_response_code(404);
            echo 'Course not found.';
            return;
        }
        $this->render('admin/courses/edit', [
            'pageTitle' => 'Edit Course',
            'course' => $course,
            'active' => 'courses',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/courses'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $code = trim($_POST['code'] ?? '');
        $title = trim($_POST['title'] ?? '');

        if ($id <= 0 || $code === '' || $title === '') {
            set_flash('error', 'Course code and title are required.');
            redirect(url('/admin/courses/edit?id=' . $id));
        }

        $this->model->update($id, [
            'code' => $code,
            'title' => $title,
        ]);

        set_flash('success', 'Course updated successfully.');
        redirect(url('/admin/courses'));
    }

    public function delete(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/courses'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
            set_flash('success', 'Course deleted.');
        }
        redirect(url('/admin/courses'));
    }
}

