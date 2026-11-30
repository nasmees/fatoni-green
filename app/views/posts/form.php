<?php
/** ฟอร์มเพิ่ม/แก้ไขบทความ — $post = null (create) หรือ array (edit), $errors = [] */
$isEdit = $post !== null;
$errors = $errors ?? [];
$old = function ($key, $default = '') use ($post, $isEdit) {
    if (!$isEdit && isset($_POST[$key])) return $_POST[$key];
    return $post[$key] ?? $default;
};
$err = function ($key) use ($errors) {
    return !empty($errors[$key]) ? '<p class="mt-1 text-xs text-red-600">' . e($errors[$key]) . '</p>' : '';
};
?>
<form method="POST" action="<?= e($isEdit ? url('/posts/' . $post['id']) : url('/posts')) ?>" class="space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">หัวข้อบทความ <span class="text-red-500">*</span></label>
        <input type="text" name="title" required value="<?= e($old('title')) ?>"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        <?= $err('title') ?>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-gray-400 font-normal">(เว้นว่าง = สร้างจากหัวข้อ)</span></label>
            <input type="text" name="slug" value="<?= e($old('slug')) ?>" placeholder="my-first-post"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none font-mono">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">สถานะ</label>
            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                <option value="draft" <?= $old('status', 'draft') === 'draft' ? 'selected' : '' ?>>ฉบับร่าง</option>
                <option value="published" <?= $old('status') === 'published' ? 'selected' : '' ?>>เผยแพร่</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">เนื้อหา</label>
        <textarea name="content" rows="10"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"><?= e($old('content')) ?></textarea>
        <p class="mt-1 text-xs text-gray-400">รองรับข้อความธรรมดา/HTML — ต่อ wysiwyg editor ภายหลังได้</p>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="bg-primary-700 hover:bg-primary-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i> บันทึก
        </button>
        <a href="<?= e(url('/posts')) ?>" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">ยกเลิก</a>
    </div>
</form>
