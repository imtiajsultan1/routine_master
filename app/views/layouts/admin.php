<?php
$active = $active ?? '';
if (!function_exists('nav_class')) {
    function nav_class(string $name, string $active): string
    {
        return $name === $active
            ? 'bg-slate-800 text-white'
            : 'text-slate-300 hover:bg-slate-800 hover:text-white';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Admin') ?> - DIU Routine Master</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Sora', 'sans-serif'],
                        body: ['Sora', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-900 font-body">
<div class="min-h-screen flex">
    <aside class="w-64 bg-slate-900 text-slate-100 flex flex-col">
        <div class="p-6 border-b border-slate-800">
            <p class="text-sm uppercase tracking-widest text-slate-400">Admin</p>
            <a class="text-xl font-semibold" href="<?= esc(url('/admin')) ?>">DIU Routine Master</a>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a class="block px-4 py-2 rounded-lg <?= nav_class('dashboard', $active) ?>" href="<?= esc(url('/admin')) ?>">Dashboard</a>
            <a class="block px-4 py-2 rounded-lg <?= nav_class('teachers', $active) ?>" href="<?= esc(url('/admin/teachers')) ?>">Teachers</a>
            <a class="block px-4 py-2 rounded-lg <?= nav_class('courses', $active) ?>" href="<?= esc(url('/admin/courses')) ?>">Courses</a>
            <a class="block px-4 py-2 rounded-lg <?= nav_class('rooms', $active) ?>" href="<?= esc(url('/admin/rooms')) ?>">Rooms</a>
            <a class="block px-4 py-2 rounded-lg <?= nav_class('sections', $active) ?>" href="<?= esc(url('/admin/sections')) ?>">Sections</a>
            <a class="block px-4 py-2 rounded-lg <?= nav_class('time_slots', $active) ?>" href="<?= esc(url('/admin/time-slots')) ?>">Time Slots</a>
            <a class="block px-4 py-2 rounded-lg <?= nav_class('schedule', $active) ?>" href="<?= esc(url('/admin/schedule')) ?>">Schedule</a>
        </nav>
        <div class="p-4 border-t border-slate-800">
            <a class="text-sm text-slate-300 hover:text-white" href="<?= esc(url('/')) ?>">Public view</a>
        </div>
    </aside>
    <div class="flex-1 flex flex-col">
        <header class="bg-white shadow-sm border-b border-slate-200">
            <div class="flex items-center justify-between px-8 py-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">DIU Routine Master</p>
                    <h1 class="text-2xl font-semibold text-slate-900"><?= esc($pageTitle ?? 'Admin') ?></h1>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-500">Signed in as <?= esc($_SESSION['admin_username'] ?? 'Admin') ?></span>
                    <a class="px-4 py-2 text-sm rounded-lg bg-slate-900 text-white hover:bg-slate-800" href="<?= esc(url('/admin/logout')) ?>">Logout</a>
                </div>
            </div>
        </header>
        <main class="flex-1 p-8">
            <?= $content ?>
        </main>
    </div>
</div>
</body>
</html>

