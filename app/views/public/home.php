<div class="grid lg:grid-cols-2 gap-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h2 class="text-xl font-semibold mb-2">View by Section</h2>
        <p class="text-slate-500 mb-4">Choose a section to see the weekly routine.</p>
        <form method="get" action="<?= esc(url('/section')) ?>" class="space-y-4">
            <select class="w-full rounded-lg border border-slate-300 px-3 py-2" name="section_id" required>
                <option value="">Select section</option>
                <?php foreach ($sections as $section): ?>
                    <option value="<?= esc((string) $section['id']) ?>"><?= esc($section['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="w-full rounded-lg bg-slate-900 text-white py-2 hover:bg-slate-800" type="submit">Show Routine</button>
        </form>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h2 class="text-xl font-semibold mb-2">View by Teacher</h2>
        <p class="text-slate-500 mb-4">Find a teacher's weekly schedule.</p>
        <form method="get" action="<?= esc(url('/teacher')) ?>" class="space-y-4">
            <select class="w-full rounded-lg border border-slate-300 px-3 py-2" name="teacher_id" required>
                <option value="">Select teacher</option>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?= esc((string) $teacher['id']) ?>"><?= esc($teacher['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="w-full rounded-lg bg-slate-900 text-white py-2 hover:bg-slate-800" type="submit">Show Routine</button>
        </form>
    </div>
</div>

<div class="mt-10 bg-slate-900 text-white rounded-2xl p-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold">Need updates?</h3>
            <p class="text-slate-300">Ask the admin team to update conflicts or add new routine slots.</p>
        </div>
        <a class="px-4 py-2 rounded-lg bg-white text-slate-900 font-semibold" href="<?= esc(url('/admin/login')) ?>">Admin Portal</a>
    </div>
</div>

