<?php
/** หน้า login — $errors = ['login' => '...'] */
$errors = $errors ?? [];
?>
<form method="POST" action="<?= e(url('/login')) ?>" class="space-y-4">
    <?= csrf_field() ?>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อผู้ใช้</label>
        <div class="relative">
            <i data-lucide="user" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" name="username" required autofocus
                   value="<?= e($_POST['username'] ?? '') ?>"
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm"
                   placeholder="username">
        </div>
        <?php if (!empty($errors['username'])): ?>
            <p class="mt-1 text-xs text-red-600"><?= e($errors['username']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่าน</label>
        <div class="relative">
            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="password" name="password" required
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm"
                   placeholder="••••••••">
        </div>
        <?php if (!empty($errors['password'])): ?>
            <p class="mt-1 text-xs text-red-600"><?= e($errors['password']) ?></p>
        <?php endif; ?>
    </div>

    <?php if (!empty($errors['login'])): ?>
        <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
            <?= e($errors['login']) ?>
        </div>
    <?php endif; ?>

    <button type="submit"
            class="w-full bg-primary-700 hover:bg-primary-800 text-white font-medium py-2.5 rounded-lg transition flex items-center justify-center gap-2">
        <i data-lucide="log-in" class="w-4 h-4"></i>
        เข้าสู่ระบบ
    </button>

    <div class="text-center">
        <a href="<?= e(url('/forgot-password')) ?>" class="text-sm text-primary-700 hover:underline">ลืมรหัสผ่าน?</a>
    </div>
</form>
