<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Teacher Routine</p>
        <h2 class="text-2xl font-semibold text-slate-900"><?= esc($teacher['name']) ?></h2>
        <p class="text-sm text-slate-500 mt-1"><?= esc($teacher['email']) ?></p>
    </div>
    <button class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" onclick="window.print()">Print Routine</button>
</div>

<div class="overflow-x-auto bg-white rounded-2xl shadow-sm border border-slate-200">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-4 py-3">Day</th>
                <?php foreach ($timeSlots as $slot): ?>
                    <th class="text-left px-4 py-3">
                        <?= esc($slot['start_time']) ?> - <?= esc($slot['end_time']) ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            <?php foreach ($days as $day): ?>
                <tr>
                    <td class="px-4 py-3 font-semibold text-slate-900 bg-slate-50/60"><?= esc($day) ?></td>
                    <?php foreach ($timeSlots as $slot): ?>
                        <?php $entries = $grid[$day][$slot['id']] ?? []; ?>
                        <td class="px-4 py-3 align-top">
                            <?php if (empty($entries)): ?>
                                <span class="text-slate-300">-</span>
                            <?php else: ?>
                                <div class="space-y-2">
                                    <?php foreach ($entries as $entry): ?>
                                        <div class="rounded-lg border border-slate-200 px-3 py-2 bg-slate-50">
                                            <div class="text-sm font-semibold text-slate-900"><?= esc($entry['course_code']) ?></div>
                                            <div class="text-xs text-slate-500">Section <?= esc($entry['section_name']) ?> - Room <?= esc($entry['room_name']) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

