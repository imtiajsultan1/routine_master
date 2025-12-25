<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-sm text-slate-500">Maintain academic sections and cohorts.</p>
    </div>
    <a class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" href="<?= esc(url('/admin/sections/create')) ?>">Add Section</a>
</div>

<?php if (!empty($success)): ?>
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
        <?= esc($success) ?>
    </div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
        <?= esc($error) ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-4 py-3">Section</th>
                <th class="text-left px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            <?php foreach ($sections as $section): ?>
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900"><?= esc($section['name']) ?></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a class="px-3 py-1 text-xs rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50" href="<?= esc(url('/admin/sections/edit?id=' . $section['id'])) ?>">Edit</a>
                            <form method="post" action="<?= esc(url('/admin/sections/delete')) ?>" onsubmit="return confirm('Delete this section?');">
                                <input type="hidden" name="id" value="<?= esc((string) $section['id']) ?>">
                                <button class="px-3 py-1 text-xs rounded-lg bg-red-500 text-white hover:bg-red-600" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($sections)): ?>
                <tr>
                    <td class="px-4 py-6 text-center text-slate-500" colspan="2">No sections yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

