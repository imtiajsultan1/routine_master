<?php

declare(strict_types=1);

class SectionsController extends BaseController
{
    private SectionModel $model;

    public function __construct()
    {
        $this->model = new SectionModel();
    }

    public function index(): void
    {
        require_admin();
        $sections = $this->model->all();
        $this->render('admin/sections/index', [
            'pageTitle' => 'Sections',
            'sections' => $sections,
            'active' => 'sections',
            'success' => get_flash('success'),
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        require_admin();
        $this->render('admin/sections/create', [
            'pageTitle' => 'Add Section',
            'active' => 'sections',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function store(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/sections'));
        }
        $name = trim($_POST['name'] ?? '');

        if ($name === '') {
            set_flash('error', 'Section name is required.');
            redirect(url('/admin/sections/create'));
        }

        $this->model->create([
            'name' => $name,
        ]);

        set_flash('success', 'Section created successfully.');
        redirect(url('/admin/sections'));
    }

    public function edit(): void
    {
        require_admin();
        $id = (int) ($_GET['id'] ?? 0);
        $section = $this->model->find($id);
        if (!$section) {
            http_response_code(404);
            echo 'Section not found.';
            return;
        }
        $this->render('admin/sections/edit', [
            'pageTitle' => 'Edit Section',
            'section' => $section,
            'active' => 'sections',
            'error' => get_flash('error'),
        ], 'layouts/admin');
    }

    public function update(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/sections'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');

        if ($id <= 0 || $name === '') {
            set_flash('error', 'Section name is required.');
            redirect(url('/admin/sections/edit?id=' . $id));
        }

        $this->model->update($id, [
            'name' => $name,
        ]);

        set_flash('success', 'Section updated successfully.');
        redirect(url('/admin/sections'));
    }

    public function delete(): void
    {
        require_admin();
        if (!is_post()) {
            redirect(url('/admin/sections'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
            set_flash('success', 'Section deleted.');
        }
        redirect(url('/admin/sections'));
    }
}

