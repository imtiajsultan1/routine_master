<?php

declare(strict_types=1);

class AdminController extends BaseController
{
    public function dashboard(): void
    {
        require_admin();

        $counts = [
            'teachers' => (int) db()->query('SELECT COUNT(*) FROM teachers')->fetchColumn(),
            'courses' => (int) db()->query('SELECT COUNT(*) FROM courses')->fetchColumn(),
            'rooms' => (int) db()->query('SELECT COUNT(*) FROM rooms')->fetchColumn(),
            'sections' => (int) db()->query('SELECT COUNT(*) FROM sections')->fetchColumn(),
            'time_slots' => (int) db()->query('SELECT COUNT(*) FROM time_slots')->fetchColumn(),
            'schedule' => (int) db()->query('SELECT COUNT(*) FROM schedule')->fetchColumn(),
        ];

        $this->render('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'counts' => $counts,
            'active' => 'dashboard',
        ], 'layouts/admin');
    }
}

