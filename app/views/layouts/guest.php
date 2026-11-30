<?php
/**
 * Guest layout — centered card สำหรับหน้า login/register
 * ตัวแปร: $content (rendered view), $errors (array), $page_title
 */
$title = $page_title ?? ($this->config['app_name'] ?? 'App');
$errors = $errors ?? [];
$flashError = $_SESSION['_flash']['error'] ?? null;
$flashSuccess = $_SESSION['_flash']['success'] ?? null;
unset($_SESSION['_flash']['error'], $_SESSION['_flash']['success']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - <?= e($this->config['app_name'] ?? 'App') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9f4', 100: '#dcf2e7', 200: '#b9e4d0', 300: '#8dd3b4',
                            400: '#5cb894', 500: '#2f9c74', 600: '#147a58', 700: '#0B5D3B',
                            800: '#094a2f', 900: '#063a24', 950: '#042a19'
                        }
                    },
                    fontFamily: { sans: ['Noto Sans Thai', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>body { font-family: 'Noto Sans Thai', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-primary-50 via-white to-primary-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-700 rounded-2xl shadow-lg mb-4">
                <i data-lucide="layout-dashboard" class="w-8 h-8 text-white"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800"><?= e($this->config['app_name'] ?? 'App') ?></h1>
            <p class="text-gray-500 text-sm mt-1">เข้าสู่ระบบเพื่อจัดการ</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <?php if (!empty($errors)): ?>
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e(is_array($err) ? implode(', ', $err) : $err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    <?= e($flashError) ?>
                </div>
            <?php endif; ?>
            <?php if ($flashSuccess): ?>
                <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    <?= e($flashSuccess) ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
