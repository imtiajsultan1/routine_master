<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-xl">
    <h2 class="text-lg font-semibold mb-4">Edit Course</h2>
    <?php if (!empty($error)): ?>
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= esc(url('/admin/courses/update')) ?>" class="space-y-4">
        <input type="hidden" name="id" value="<?= esc((string) $course['id']) ?>">
        <div>
            <label class="block text-sm font-medium text-slate-700" for="code">Course Code</label>
            <input class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="code" name="code" type="text" value="<?= esc($course['code']) ?>" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="title">Course Title</label>
            <input class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="title" name="title" type="text" value="<?= esc($course['title']) ?>" required>
        </div>
        <div class="flex gap-3">
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" type="submit">Update</button>
            <a class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50" href="<?= esc(url('/admin/courses')) ?>">Cancel</a>
        </div>
    </form>
</div>

