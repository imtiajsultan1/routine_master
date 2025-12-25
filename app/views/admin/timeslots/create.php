<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-xl">
    <h2 class="text-lg font-semibold mb-4">New Time Slot</h2>
    <?php if (!empty($error)): ?>
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= esc(url('/admin/time-slots/store')) ?>" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700" for="start_time">Start Time</label>
            <input class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="start_time" name="start_time" type="time" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="end_time">End Time</label>
            <input class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="end_time" name="end_time" type="time" required>
        </div>
        <div class="flex gap-3">
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" type="submit">Save</button>
            <a class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50" href="<?= esc(url('/admin/time-slots')) ?>">Cancel</a>
        </div>
    </form>
</div>

