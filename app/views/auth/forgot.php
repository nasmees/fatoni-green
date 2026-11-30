<?php
/** หน้าขอลิงก์รีเซ็ตรหัสผ่าน — $errors = ['email' => '...'] */
$errors = $errors ?? [];
?>
<form method="POST" action="<?= e(url('/forgot-password')) ?>" class="space-y-4">
    <?= csrf_field() ?>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">อีเมลที่ลงทะเบียน</label>
        <div class="relative">
            <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="email" name="email" required autofocus
                   value="<?= e($_POST['email'] ?? '') ?>"
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm"
                   placeholder="you@example.com">
        </div>
        <?php if (!empty($errors['email'])): ?>
            <p class="mt-1 text-xs text-red-600"><?= e($errors['email']) ?></p>
        <?php endif; ?>
    </div>

    <button type="submit"
            class="w-full bg-primary-700 hover:bg-primary-800 text-white font-medium py-2.5 rounded-lg transition flex items-center justify-center gap-2">
        <i data-lucide="send" class="w-4 h-4"></i>
        ส่งลิงก์รีเซ็ตรหัสผ่าน
    </button>

    <div class="text-center">
        <a href="<?= e(url('/login')) ?>" class="text-sm text-gray-500 hover:text-gray-700">← กลับไปหน้าเข้าสู่ระบบ</a>
    </div>
</form>
