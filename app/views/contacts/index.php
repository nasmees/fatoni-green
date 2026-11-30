<?php
/** รายการข้อความติดต่อ — search + filter status + pagination */
$contacts = $contacts ?? ['items' => [], 'total' => 0, 'current_page' => 1, 'last_page' => 1];
$q = $q ?? '';
$status = $status ?? '';
$statusLabel = ['new' => 'ใหม่', 'read' => 'อ่านแล้ว', 'replied' => 'ตอบแล้ว'];
$statusColor = ['new' => 'bg-blue-100 text-blue-700', 'read' => 'bg-gray-100 text-gray-600', 'replied' => 'bg-green-100 text-green-700'];
?>
<!-- Filter bar -->
<form method="GET" action="<?= e(url('/contacts')) ?>" class="bg-white rounded-xl border border-gray-200 p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-medium text-gray-500 mb-1">ค้นหา</label>
        <div class="relative">
            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="ชื่อ / อีเมล / เบอร์ / หัวข้อ / ข้อความ"
                   class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">สถานะ</label>
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            <option value="">ทั้งหมด</option>
            <?php foreach ($statusLabel as $k => $label): ?>
                <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="bg-primary-700 hover:bg-primary-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
        <i data-lucide="filter" class="w-4 h-4"></i> กรอง
    </button>
    <a href="<?= e(url('/contacts')) ?>" class="text-sm text-gray-500 hover:text-gray-700 px-2 py-2">ล้าง</a>
</form>

<!-- Table card -->
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">ข้อความติดต่อ
            <?php if ($newCount > 0): ?>
                <span class="ml-2 inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700"><?= $newCount ?> ใหม่</span>
            <?php endif; ?>
            <span class="text-sm font-normal text-gray-400">(<?= number_format($contacts['total']) ?> รายการ)</span>
        </h2>
    </div>

    <?php if (empty($contacts['items'])): ?>
        <div class="p-12 text-center">
            <i data-lucide="mail" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
            <p class="text-gray-400 text-sm">ยังไม่มีข้อความ</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">ผู้ส่ง</th>
                        <th class="px-5 py-3 text-left">ช่องทางติดต่อ</th>
                        <th class="px-5 py-3 text-left">หัวข้อ</th>
                        <th class="px-5 py-3 text-left">ข้อความ</th>
                        <th class="px-5 py-3 text-left">สถานะ</th>
                        <th class="px-5 py-3 text-left">วันที่</th>
                        <th class="px-5 py-3 text-right">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($contacts['items'] as $c): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="font-medium text-gray-800"><?= e($c['name']) ?></div>
                                <div class="text-xs text-gray-400"><?= e($c['ip'] ?? '') ?></div>
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">
                                <?= e($c['email'] ?: '-') ?><br><?= e($c['phone'] ?: '') ?>
                            </td>
                            <td class="px-5 py-3 text-gray-600"><?= e($c['subject'] ?: '-') ?></td>
                            <td class="px-5 py-3 text-gray-500 max-w-[220px] truncate" title="<?= e($c['message']) ?>"><?= e($c['message']) ?></td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium <?= $statusColor[$c['status']] ?? $statusColor['new'] ?>">
                                    <?= e($statusLabel[$c['status']] ?? $c['status']) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 whitespace-nowrap"><?= e(format_date($c['created_at'])) ?></td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex gap-2 items-center">
                                    <?php if ($c['status'] !== 'read'): ?>
                                        <form method="POST" action="<?= e(url('/contacts/' . $c['id'] . '/status')) ?>" class="inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="read">
                                            <button type="submit" class="text-primary-700 hover:text-primary-900 text-sm font-medium">อ่านแล้ว</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($c['status'] !== 'replied'): ?>
                                        <form method="POST" action="<?= e(url('/contacts/' . $c['id'] . '/status')) ?>" class="inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="replied">
                                            <button type="submit" class="text-green-600 hover:text-green-800 text-sm font-medium">ตอบแล้ว</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= e(url('/contacts/' . $c['id'] . '/delete')) ?>" class="inline"
                                          onsubmit="return confirm('ลบข้อความนี้ ?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">ลบ</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($contacts['last_page'] > 1): ?>
            <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">หน้า <?= $contacts['current_page'] ?> / <?= $contacts['last_page'] ?></p>
                <div class="flex gap-1">
                    <?php
                    $mkUrl = function ($p) use ($q, $status) {
                        return url('/contacts?' . http_build_query(array_filter(['q' => $q, 'status' => $status, 'page' => $p])));
                    };
                    ?>
                    <?php if ($contacts['current_page'] > 1): ?>
                        <a href="<?= e($mkUrl($contacts['current_page'] - 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ก่อนหน้า</a>
                    <?php endif; ?>
                    <?php if ($contacts['current_page'] < $contacts['last_page']): ?>
                        <a href="<?= e($mkUrl($contacts['current_page'] + 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ถัดไป</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
