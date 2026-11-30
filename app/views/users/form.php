<?php
/** ฟอร์มเพิ่ม/แก้ไขผู้ใช้ — $user = null (create) หรือ array (edit), $errors = [] */
$isEdit = $user !== null;
$errors = $errors ?? [];
$old = function ($key, $default = '') use ($user, $isEdit) {
    if (!$isEdit && isset($_POST[$key])) return $_POST[$key];
    return $user[$key] ?? $default;
};
$err = function ($key) use ($errors) {
    return !empty($errors[$key]) ? '<p class="mt-1 text-xs text-red-600">' . e($errors[$key]) . '</p>' : '';
};
?>
<form method="POST" action="<?= e($isEdit ? url('/users/' . $user['id']) : url('/users')) ?>" class="space-y-5">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อผู้ใช้ <span class="text-red-500">*</span></label>
            <input type="text" name="username" required value="<?= e($old('username')) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            <?= $err('username') ?>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อ-นามสกุล <span class="text-red-500">*</span></label>
            <input type="text" name="name" required value="<?= e($old('name')) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            <?= $err('name') ?>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">อีเมล</label>
            <input type="email" name="email" value="<?= e($old('email')) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            <?= $err('email') ?>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">เบอร์โทร</label>
            <input type="text" name="phone" value="<?= e($old('phone')) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">บทบาท</label>
            <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                <option value="user" <?= $old('role', 'user') === 'user' ? 'selected' : '' ?>>user</option>
                <option value="admin" <?= $old('role') === 'admin' ? 'selected' : '' ?>>admin</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">สถานะ</label>
            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                <option value="active" <?= $old('status', 'active') === 'active' ? 'selected' : '' ?>>ใช้งาน</option>
                <option value="suspended" <?= $old('status') === 'suspended' ? 'selected' : '' ?>>ระงับ</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                รหัสผ่าน <?= $isEdit ? '<span class="text-gray-400 font-normal">(เว้นว่างถ้าไม่เปลี่ยน)</span>' : '<span class="text-red-500">*</span>' ?>
            </label>
            <input type="password" name="password" <?= $isEdit ? '' : 'required' ?> minlength="6"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                   placeholder="อย่างน้อย 6 ตัวอักษร">
            <?= $err('password') ?>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="bg-primary-700 hover:bg-primary-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i> บันทึก
        </button>
        <a href="<?= e(url('/users')) ?>" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">ยกเลิก</a>
    </div>
</form>
