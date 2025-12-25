<?php

declare(strict_types=1);

class AuthController extends BaseController
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            redirect(url('/admin'));
        }
        $this->render('admin/login', [
            'pageTitle' => 'Admin Login',
            'error' => get_flash('error'),
        ], 'layouts/auth');
    }

    public function login(): void
    {
        if (!is_post()) {
            redirect(url('/admin/login'));
        }
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $adminModel = new AdminModel();
        $admin = $adminModel->findByUsername($username);

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            set_flash('error', 'Invalid username or password.');
            redirect(url('/admin/login'));
        }

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect(url('/admin'));
    }

    public function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_username']);
        redirect(url('/admin/login'));
    }
}

