<?php
/** Activity log — admin only */
$logs = $logs ?? ['items' => [], 'total' => 0, 'current_page' => 1, 'last_page' => 1];
$actions = $actions ?? [];
$action = $action ?? '';
?>
<!-- Filter bar -->
<form method="GET" action="<?= e(url('/logs')) ?>" class="bg-white rounded-xl border border-gray-200 p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">Action</label>
        <select name="action" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            <option value="">ทั้งหมด</option>
            <?php foreach ($actions as $a): ?>
                <option value="<?= e($a) ?>" <?= $action === $a ? 'selected' : '' ?>><?= e($a) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="bg-primary-700 hover:bg-primary-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
        <i data-lucide="filter" class="w-4 h-4"></i> กรอง
    </button>
    <a href="<?= e(url('/logs')) ?>" class="text-sm text-gray-500 hover:text-gray-700 px-2 py-2">ล้าง</a>
</form>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-800">Activity Log <span class="text-sm font-normal text-gray-400">(<?= number_format($logs['total']) ?> รายการ)</span></h2>
    </div>

    <?php if (empty($logs['items'])): ?>
        <div class="p-12 text-center">
            <i data-lucide="scroll-text" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
            <p class="text-gray-400 text-sm">ยังไม่มี log</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">เวลา</th>
                        <th class="px-5 py-3 text-left">ผู้ใช้</th>
                        <th class="px-5 py-3 text-left">Action</th>
                        <th class="px-5 py-3 text-left">เป้าหมาย</th>
                        <th class="px-5 py-3 text-left">รายละเอียด</th>
                        <th class="px-5 py-3 text-left">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($logs['items'] as $l): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 text-gray-500 whitespace-nowrap"><?= e(format_date($l['created_at'])) ?></td>
                            <td class="px-5 py-3 text-gray-600"><?= e($l['user_name'] ?? $l['username'] ?? '-') ?></td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700 font-mono"><?= e($l['action']) ?></span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">
                                <?= e($l['target_type'] ? $l['target_type'] . '#' . $l['target_id'] : '-') ?>
                            </td>
                            <td class="px-5 py-3 text-gray-500"><?= e($l['note'] ?? '') ?></td>
                            <td class="px-5 py-3 text-gray-400 text-xs"><?= e($l['ip'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($logs['last_page'] > 1): ?>
            <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">หน้า <?= $logs['current_page'] ?> / <?= $logs['last_page'] ?></p>
                <div class="flex gap-1">
                    <?php
                    $mkUrl = function ($p) use ($action) {
                        return url('/logs?' . http_build_query(array_filter(['action' => $action, 'page' => $p])));
                    };
                    ?>
                    <?php if ($logs['current_page'] > 1): ?>
                        <a href="<?= e($mkUrl($logs['current_page'] - 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ก่อนหน้า</a>
                    <?php endif; ?>
                    <?php if ($logs['current_page'] < $logs['last_page']): ?>
                        <a href="<?= e($mkUrl($logs['current_page'] + 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ถัดไป</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
