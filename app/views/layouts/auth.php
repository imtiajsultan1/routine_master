<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Login') ?> - DIU Routine Master</title>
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
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-slate-100 font-body">
<div class="min-h-screen flex items-center justify-center px-6">
    <div class="max-w-md w-full">
        <div class="mb-8 text-center">
            <p class="text-xs uppercase tracking-[0.4em] text-slate-400">DIU Routine Master</p>
            <h1 class="text-3xl font-semibold mt-2">Admin Access</h1>
            <p class="text-slate-400 mt-2">Sign in to manage routines and resources.</p>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-8 shadow-xl">
            <?= $content ?>
        </div>
        <p class="text-center text-sm text-slate-400 mt-6">Return to <a class="text-slate-200 hover:text-white" href="<?= esc(url('/')) ?>">public routine view</a>.</p>
    </div>
</div>
</body>
</html>

