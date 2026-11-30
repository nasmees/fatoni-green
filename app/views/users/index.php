<?php
/** รายการผู้ใช้ — search + filter + pagination + ลบ */
$users = $users ?? ['items' => [], 'total' => 0, 'current_page' => 1, 'last_page' => 1, 'per_page' => 15];
$q = $q ?? '';
$role = $role ?? '';
$status = $status ?? '';
?>
<!-- Filter bar -->
<form method="GET" action="<?= e(url('/users')) ?>" class="bg-white rounded-xl border border-gray-200 p-4 mb-4 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-medium text-gray-500 mb-1">ค้นหา</label>
        <div class="relative">
            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="ชื่อผู้ใช้ / ชื่อ / อีเมล / เบอร์โทร"
                   class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">บทบาท</label>
        <select name="role" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            <option value="">ทั้งหมด</option>
            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>admin</option>
            <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>user</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1">สถานะ</label>
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            <option value="">ทั้งหมด</option>
            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>ใช้งาน</option>
            <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>ระงับ</option>
        </select>
    </div>
    <button type="submit" class="bg-primary-700 hover:bg-primary-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
        <i data-lucide="filter" class="w-4 h-4"></i> กรอง
    </button>
    <a href="<?= e(url('/users')) ?>" class="text-sm text-gray-500 hover:text-gray-700 px-2 py-2">ล้าง</a>
</form>

<!-- Table card -->
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">ผู้ใช้ <span class="text-sm font-normal text-gray-400">(<?= number_format($users['total']) ?> รายการ)</span></h2>
        <div class="flex items-center gap-2">
            <a href="<?= e(url('/users/export?' . http_build_query(array_filter(['q' => $q, 'role' => $role, 'status' => $status])))) ?>"
               class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4"></i> Export CSV
            </a>
            <a href="<?= e(url('/users/create')) ?>" class="bg-primary-700 hover:bg-primary-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i> เพิ่มผู้ใช้
            </a>
        </div>
    </div>

    <?php if (empty($users['items'])): ?>
        <div class="p-12 text-center">
            <i data-lucide="users" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
            <p class="text-gray-400 text-sm">ไม่พบข้อมูล</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">ชื่อผู้ใช้</th>
                        <th class="px-5 py-3 text-left">ชื่อ-นามสกุล</th>
                        <th class="px-5 py-3 text-left">อีเมล</th>
                        <th class="px-5 py-3 text-left">บทบาท</th>
                        <th class="px-5 py-3 text-left">สถานะ</th>
                        <th class="px-5 py-3 text-left">เข้าสู่ระบบล่าสุด</th>
                        <th class="px-5 py-3 text-right">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($users['items'] as $u): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800"><?= e($u['username']) ?></td>
                            <td class="px-5 py-3 text-gray-600"><?= e($u['name']) ?></td>
                            <td class="px-5 py-3 text-gray-500"><?= e($u['email'] ?: '-') ?></td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium <?= $u['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' ?>">
                                    <?= e($u['role']) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium <?= $u['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                    <?= e($u['status'] === 'active' ? 'ใช้งาน' : 'ระงับ') ?>
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 whitespace-nowrap"><?= e(format_date($u['last_login_at'] ?? '')) ?: '-' ?></td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <a href="<?= e(url('/users/' . $u['id'] . '/edit')) ?>" class="text-primary-700 hover:text-primary-900 text-sm font-medium mr-3">แก้ไข</a>
                                <form method="POST" action="<?= e(url('/users/' . $u['id'] . '/delete')) ?>" class="inline"
                                      onsubmit="return confirm('ลบผู้ใช้ <?= e(addslashes($u['username'])) ?> ?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($users['last_page'] > 1): ?>
            <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">หน้า <?= $users['current_page'] ?> / <?= $users['last_page'] ?></p>
                <div class="flex gap-1">
                    <?php
                    $mkUrl = function ($p) use ($q, $role, $status) {
                        return url('/users?' . http_build_query(array_filter(['q' => $q, 'role' => $role, 'status' => $status, 'page' => $p])));
                    };
                    ?>
                    <?php if ($users['current_page'] > 1): ?>
                        <a href="<?= e($mkUrl($users['current_page'] - 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ก่อนหน้า</a>
                    <?php endif; ?>
                    <?php if ($users['current_page'] < $users['last_page']): ?>
                        <a href="<?= e($mkUrl($users['current_page'] + 1)) ?>" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">ถัดไป</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
