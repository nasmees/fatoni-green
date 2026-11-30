<?php
/** หน้าตั้งรหัสผ่านใหม่ — $token, $valid (bool), $errors */
$errors = $errors ?? [];
$token = $token ?? '';
$valid = $valid ?? false;
?>
<?php if (!$valid): ?>
    <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm mb-4">
        ลิงก์รีเซ็ตรหัสผ่านไม่ถูกต้องหรือหมดอายุแล้ว
    </div>
    <a href="<?= e(url('/forgot-password')) ?>" class="block text-center text-sm text-primary-700 hover:underline">
        ขอลิงก์ใหม่
    </a>
<?php else: ?>
<form method="POST" action="<?= e(url('/reset-password')) ?>" class="space-y-4">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่านใหม่</label>
        <div class="relative">
            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="password" name="password" required minlength="6" autofocus
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm"
                   placeholder="อย่างน้อย 6 ตัวอักษร">
        </div>
        <?php if (!empty($errors['password'])): ?>
            <p class="mt-1 text-xs text-red-600"><?= e($errors['password']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">ยืนยันรหัสผ่านใหม่</label>
        <div class="relative">
            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="password" name="password_confirm" required minlength="6"
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm"
                   placeholder="พิมพ์รหัสผ่านอีกครั้ง">
        </div>
        <?php if (!empty($errors['password_confirm'])): ?>
            <p class="mt-1 text-xs text-red-600"><?= e($errors['password_confirm']) ?></p>
        <?php endif; ?>
    </div>

    <?php if (!empty($errors['token'])): ?>
        <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <?= e($errors['token']) ?>
        </div>
    <?php endif; ?>

    <button type="submit"
            class="w-full bg-primary-700 hover:bg-primary-800 text-white font-medium py-2.5 rounded-lg transition flex items-center justify-center gap-2">
        <i data-lucide="key-round" class="w-4 h-4"></i>
        ตั้งรหัสผ่านใหม่
    </button>
</form>
<?php endif; ?>
