<?php if (!empty($error)): ?>
    <div class="mb-4 rounded-lg bg-red-500/20 border border-red-500/40 text-red-100 px-4 py-3 text-sm">
        <?= esc($error) ?>
    </div>
<?php endif; ?>
<form method="post" action="<?= esc(url('/admin/login')) ?>" class="space-y-4">
    <div>
        <label class="block text-sm text-slate-200 mb-1" for="username">Username</label>
        <input class="w-full rounded-lg bg-white/10 border border-white/20 px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-emerald-400" id="username" name="username" type="text" required>
    </div>
    <div>
        <label class="block text-sm text-slate-200 mb-1" for="password">Password</label>
        <input class="w-full rounded-lg bg-white/10 border border-white/20 px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-emerald-400" id="password" name="password" type="password" required>
    </div>
    <button class="w-full rounded-lg bg-emerald-400 text-slate-900 font-semibold py-2 hover:bg-emerald-300" type="submit">Sign In</button>
</form>

