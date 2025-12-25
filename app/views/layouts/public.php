<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'DIU Routine Master') ?></title>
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
    <style>
        .grid-glow {
            background-image:
                radial-gradient(circle at top left, rgba(15, 118, 110, 0.25), transparent 45%),
                radial-gradient(circle at bottom right, rgba(234, 179, 8, 0.15), transparent 45%),
                linear-gradient(120deg, rgba(15, 23, 42, 0.92), rgba(15, 23, 42, 0.86));
        }
        .pattern {
            background-image: radial-gradient(rgba(148, 163, 184, 0.15) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="font-body text-slate-900 bg-slate-50">
    <div class="grid-glow text-white">
        <div class="pattern">
            <div class="max-w-6xl mx-auto px-6 py-10 flex flex-col gap-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.4em] text-slate-300">Department Routine</p>
                        <h1 class="text-3xl font-semibold">DIU Routine Master</h1>
                    </div>
                    <a class="px-4 py-2 text-sm rounded-full bg-white/10 hover:bg-white/20 border border-white/20" href="<?= esc(url('/admin/login')) ?>">Admin Login</a>
                </div>
                <div>
                    <p class="max-w-2xl text-slate-200">View up-to-date class schedules by section or teacher. Built for clarity, printable layouts, and conflict-free planning.</p>
                </div>
            </div>
        </div>
    </div>
    <main class="max-w-6xl mx-auto px-6 py-10">
        <?= $content ?>
    </main>
    <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
        DIU Routine Master. Built with PHP, MySQL, and TailwindCSS.
    </footer>
</body>
</html>

