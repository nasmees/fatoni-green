<?php
/** ฟอร์มแก้ไขโปรไฟล์ตัวเอง — $user = array, $errors = [] */
$errors = $errors ?? [];
$err = function ($key) use ($errors) {
    return !empty($errors[$key]) ? '<p class="mt-1 text-xs text-red-600">' . e($errors[$key]) . '</p>' : '';
};
?>
<form method="POST" action="<?= e(url('/profile')) ?>" class="space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อผู้ใช้</label>
            <input type="text" value="<?= e($user['username']) ?>" disabled
                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อ-นามสกุล <span class="text-red-500">*</span></label>
            <input type="text" name="name" required value="<?= e($_POST['name'] ?? $user['name']) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            <?= $err('name') ?>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">อีเมล</label>
            <input type="email" name="email" value="<?= e($_POST['email'] ?? $user['email']) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            <?= $err('email') ?>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">เบอร์โทร</label>
            <input type="text" name="phone" value="<?= e($_POST['phone'] ?? $user['phone']) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
    </div>

    <div class="border-t border-gray-100 pt-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">เปลี่ยนรหัสผ่าน <span class="text-gray-400 font-normal">(เว้นว่างถ้าไม่เปลี่ยน)</span></h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่านปัจจุบัน</label>
                <input type="password" name="current_password" autocomplete="current-password"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                <?= $err('current_password') ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่านใหม่</label>
                <input type="password" name="new_password" autocomplete="new-password" minlength="6"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                       placeholder="อย่างน้อย 6 ตัวอักษร">
                <?= $err('new_password') ?>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="bg-primary-700 hover:bg-primary-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i> บันทึก
        </button>
        <a href="<?= e(url('/dashboard')) ?>" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">ยกเลิก</a>
    </div>
</form>
