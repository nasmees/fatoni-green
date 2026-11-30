<?php
/** รายการบทความ — search + filter status + pagination */
$posts = $posts ?? ['items' => [], 'total' => 0, 'current_page' => 1, 'last_page' => 1];
$q = $q ?? '';
$status = $status ?? '';
$statusLabel = ['draft' => 'ฉบับร่าง', 'published' => 'เผยแพร่'];
$statusColor = ['draft' => 'bg-gray-100 text-gray-600', 'published' => 'bg-green-100 text-green-700'];
?>
<!-- Filter bar -->
<form method="GET" action="<?= e(url('/posts')) ?>" class="bg-white rounded-xl border border-gray-200 p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-medium text-gray-500 mb-1">ค้นหา</label>
        <div class="relative">
            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="หัวข้อ / เนื้อหา"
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
    <a href="<?= e(url('/posts')) ?>" class="text-sm text-gray-500 hover:text-gray-700 px-2 py-2">ล้าง</a>
</form>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">บทความ <span class="text-sm font-normal text-gray-400">(<?= number_format($posts['total']) ?> รายการ)</span></h2>
        <a href="<?= e(url('/posts/create')) ?>" class="bg-primary-700 hover:bg-primary-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i data-lucide="file-plus" class="w-4 h-4"></i> เขียนบทความ
        </a>
    </div>

    <?php if (empty($posts['items'])): ?>
        <div class="p-12 text-center">
            <i data-lucide="newspaper" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
            <p class="text-gray-400 text-sm">ยังไม่มีบทความ</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">หัวข้อ</th>
                        <th class="px-5 py-3 text-left">Slug</th>
                        <th class="px-5 py-3 text-left">ผู้เขียน</th>
                        <th class="px-5 py-3 text-left">สถานะ</th>
                        <th class="px-5 py-3 text-left">วันที่</th>
                        <th class="px-5 py-3 text-right">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($posts['items'] as $p): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800 max-w-[240px] truncate" title="<?= e($p['title']) ?>"><?= e($p['title']) ?></td>
                            <td class="px-5 py-3 text-gray-400 text-xs font-mono"><?= e($p['slug'] ?: '-') ?></td>
                            <td class="px-5 py-3 text-gray-500"><?= e($p['author_name'] ?? '-') ?></td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium <?= $statusColor[$p['status']] ?? $statusColor['draft'] ?>">
                                    <?= e($statusLabel[$p['status']] ?? $p['status']) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 whitespace-nowrap"><?= e(format_date($p['created_at'])) ?></td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <a href="<?= e(url('/posts/' . $p['id'] . '/edit')) ?>" class="text-primary-700 hover:text-primary-900 text-sm font-medium mr-3">แก้ไข</a>
                                <form method="POST" action="<?= e(url('/posts/' . $p['id'] . '/delete')) ?>" class="inline"
                                      onsubmit="return confirm('ลบบทความ <?= e(addslashes($p['title'])) ?> ?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($posts['last_page'] > 1): ?>
            <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">หน้า <?= $posts['current_page'] ?> / <?= $posts['last_page'] ?></p>
                <div class="flex gap-1">
                    <?php
                    $mkUrl = function ($p) use ($q, $status) {
                        return url('/posts?' . http_build_query(array_filter(['q' => $q, 'status' => $status, 'page' => $p])));
                    };
                    ?>
                    <?php if ($posts['current_page'] > 1): ?>
                        <a href="<?= e($mkUrl($posts['current_page'] - 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ก่อนหน้า</a>
                    <?php endif; ?>
                    <?php if ($posts['current_page'] < $posts['last_page']): ?>
                        <a href="<?= e($mkUrl($posts['current_page'] + 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ถัดไป</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
