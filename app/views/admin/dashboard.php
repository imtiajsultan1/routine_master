<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <p class="text-xs uppercase tracking-widest text-slate-400">Teachers</p>
        <h2 class="text-3xl font-semibold mt-2"><?= esc((string) $counts['teachers']) ?></h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <p class="text-xs uppercase tracking-widest text-slate-400">Courses</p>
        <h2 class="text-3xl font-semibold mt-2"><?= esc((string) $counts['courses']) ?></h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <p class="text-xs uppercase tracking-widest text-slate-400">Rooms</p>
        <h2 class="text-3xl font-semibold mt-2"><?= esc((string) $counts['rooms']) ?></h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <p class="text-xs uppercase tracking-widest text-slate-400">Sections</p>
        <h2 class="text-3xl font-semibold mt-2"><?= esc((string) $counts['sections']) ?></h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <p class="text-xs uppercase tracking-widest text-slate-400">Time Slots</p>
        <h2 class="text-3xl font-semibold mt-2"><?= esc((string) $counts['time_slots']) ?></h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <p class="text-xs uppercase tracking-widest text-slate-400">Schedule Entries</p>
        <h2 class="text-3xl font-semibold mt-2"><?= esc((string) $counts['schedule']) ?></h2>
    </div>
</div>
<div class="mt-8 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h3 class="text-lg font-semibold mb-2">Quick Actions</h3>
    <div class="flex flex-wrap gap-3">
        <a class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" href="<?= esc(url('/admin/schedule/create')) ?>">Add Schedule Entry</a>
        <a class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50" href="<?= esc(url('/admin/teachers/create')) ?>">Add Teacher</a>
        <a class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50" href="<?= esc(url('/admin/courses/create')) ?>">Add Course</a>
    </div>
</div>

