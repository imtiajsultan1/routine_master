<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h2 class="text-lg font-semibold mb-4">Edit Schedule Entry</h2>
    <?php if (!empty($error)): ?>
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= esc(url('/admin/schedule/update')) ?>" class="grid md:grid-cols-2 gap-4">
        <input type="hidden" name="id" value="<?= esc((string) $entry['id']) ?>">
        <div>
            <label class="block text-sm font-medium text-slate-700" for="day">Day</label>
            <select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="day" name="day" required>
                <option value="">Select day</option>
                <?php foreach ($days as $day): ?>
                    <option value="<?= esc($day) ?>" <?= $entry['day'] === $day ? 'selected' : '' ?>><?= esc($day) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="time_slot_id">Time Slot</label>
            <select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="time_slot_id" name="time_slot_id" required>
                <option value="">Select time slot</option>
                <?php foreach ($timeSlots as $slot): ?>
                    <option value="<?= esc((string) $slot['id']) ?>" <?= (int) $entry['time_slot_id'] === (int) $slot['id'] ? 'selected' : '' ?>><?= esc($slot['start_time']) ?> - <?= esc($slot['end_time']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="course_id">Course</label>
            <select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="course_id" name="course_id" required>
                <option value="">Select course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= esc((string) $course['id']) ?>" <?= (int) $entry['course_id'] === (int) $course['id'] ? 'selected' : '' ?>><?= esc($course['code']) ?> - <?= esc($course['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="section_id">Section</label>
            <select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="section_id" name="section_id" required>
                <option value="">Select section</option>
                <?php foreach ($sections as $section): ?>
                    <option value="<?= esc((string) $section['id']) ?>" <?= (int) $entry['section_id'] === (int) $section['id'] ? 'selected' : '' ?>><?= esc($section['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="teacher_id">Teacher</label>
            <select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="teacher_id" name="teacher_id" required>
                <option value="">Select teacher</option>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?= esc((string) $teacher['id']) ?>" <?= (int) $entry['teacher_id'] === (int) $teacher['id'] ? 'selected' : '' ?>><?= esc($teacher['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700" for="room_id">Room</label>
            <select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2" id="room_id" name="room_id" required>
                <option value="">Select room</option>
                <?php foreach ($rooms as $room): ?>
                    <option value="<?= esc((string) $room['id']) ?>" <?= (int) $entry['room_id'] === (int) $room['id'] ? 'selected' : '' ?>><?= esc($room['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2 flex gap-3">
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" type="submit">Update Schedule</button>
            <a class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50" href="<?= esc(url('/admin/schedule')) ?>">Cancel</a>
        </div>
    </form>
</div>

