<?php
/** Dashboard — stat cards + chart รายเดือน + ตารางผู้ใช้ล่าสุด */
$stats = $stats ?? [];
$recent = $recent ?? [];
$chart = $chart ?? ['labels' => [], 'users' => [], 'contacts' => []];
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">ผู้ใช้ทั้งหมด</p>
                <p class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($stats['total_users'] ?? 0) ?></p>
            </div>
            <div class="w-11 h-11 bg-primary-50 rounded-lg flex items-center justify-center">
                <i data-lucide="users" class="w-5 h-5 text-primary-700"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">ใช้งานอยู่</p>
                <p class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($stats['active_users'] ?? 0) ?></p>
            </div>
            <div class="w-11 h-11 bg-green-50 rounded-lg flex items-center justify-center">
                <i data-lucide="user-check" class="w-5 h-5 text-green-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">ผู้ดูแลระบบ</p>
                <p class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($stats['admins'] ?? 0) ?></p>
            </div>
            <div class="w-11 h-11 bg-blue-50 rounded-lg flex items-center justify-center">
                <i data-lucide="shield" class="w-5 h-5 text-blue-600"></i>
            </div>
        </div>
    </div>
    <a href="<?= e(url('/contacts')) ?>" class="bg-white rounded-xl border border-gray-200 p-5 hover:border-primary-200 hover:shadow transition block">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">ข้อความติดต่อใหม่</p>
                <p class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($stats['new_contacts'] ?? 0) ?></p>
            </div>
            <div class="w-11 h-11 bg-amber-50 rounded-lg flex items-center justify-center">
                <i data-lucide="mail" class="w-5 h-5 text-amber-600"></i>
            </div>
        </div>
    </a>
    <a href="<?= e(url('/posts')) ?>" class="bg-white rounded-xl border border-gray-200 p-5 hover:border-primary-200 hover:shadow transition block">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">บทความทั้งหมด</p>
                <p class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($stats['posts'] ?? 0) ?></p>
            </div>
            <div class="w-11 h-11 bg-primary-50 rounded-lg flex items-center justify-center">
                <i data-lucide="newspaper" class="w-5 h-5 text-primary-700"></i>
            </div>
        </div>
    </a>
</div>

<!-- Monthly chart -->
<div class="bg-white rounded-xl border border-gray-200 p-5 mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-gray-800">กิจกรรมรายเดือน <span class="text-sm font-normal text-gray-400">(ย้อนหลัง 6 เดือน)</span></h2>
        <div class="flex items-center gap-4 text-xs text-gray-500">
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-primary-600 inline-block"></span>ผู้ใช้ใหม่</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>ข้อความติดต่อ</span>
        </div>
    </div>
    <div class="h-64">
        <canvas id="monthlyChart"></canvas>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">ผู้ใช้ล่าสุด</h2>
        <a href="<?= e(url('/users')) ?>" class="text-sm text-primary-700 hover:underline flex items-center gap-1">
            ดูทั้งหมด <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
    <?php if (empty($recent)): ?>
        <div class="p-8 text-center text-gray-400 text-sm">ยังไม่มีข้อมูล</div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">ชื่อผู้ใช้</th>
                        <th class="px-5 py-3 text-left">ชื่อ-นามสกุล</th>
                        <th class="px-5 py-3 text-left">บทบาท</th>
                        <th class="px-5 py-3 text-left">สถานะ</th>
                        <th class="px-5 py-3 text-left">เข้าสู่ระบบล่าสุด</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($recent as $u): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800"><?= e($u['username']) ?></td>
                            <td class="px-5 py-3 text-gray-600"><?= e($u['name']) ?></td>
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
                            <td class="px-5 py-3 text-gray-500"><?= e(format_date($u['last_login_at'] ?? '')) ?: '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
(function () {
    const ctx = document.getElementById('monthlyChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart['labels']) ?>,
            datasets: [
                {
                    label: 'ผู้ใช้ใหม่',
                    data: <?= json_encode($chart['users']) ?>,
                    backgroundColor: '#147a58',
                    borderRadius: 6,
                    barPercentage: 0.6,
                },
                {
                    label: 'ข้อความติดต่อ',
                    data: <?= json_encode($chart['contacts']) ?>,
                    backgroundColor: '#f59e0b',
                    borderRadius: 6,
                    barPercentage: 0.6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } },
            },
        },
    });
})();
</script>
