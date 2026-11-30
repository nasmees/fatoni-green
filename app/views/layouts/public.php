<?php
/**
 * Public layout — หน้าเว็บฝั่งผู้ใช้ทั่วไป (ไม่ต้อง login)
 * ตัวแปร: $content (rendered view), $page_title, $nav (optional custom nav)
 */
$appName = $this->config['app_name'] ?? 'App';
$title = $page_title ?? $appName;
$navItems = $nav ?? [
    ['url' => '/', 'label' => 'หน้าแรก'],
    ['url' => '/#features', 'label' => 'ฟีเจอร์'],
    ['url' => '/#contact', 'label' => 'ติดต่อ'],
];
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$base = function_exists('app_base_path') ? app_base_path() : '';
if ($base !== '' && strpos($currentPath, $base) === 0) {
    $currentPath = substr($currentPath, strlen($base));
}
$currentPath = '/' . trim($currentPath, '/');
if ($currentPath === '') $currentPath = '/';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - <?= e($appName) ?></title>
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
<body class="bg-white text-gray-800 antialiased">
    <!-- Navbar -->
    <nav class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="<?= e(url('/')) ?>" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-primary-700 rounded-lg flex items-center justify-center">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 text-white"></i>
                </div>
                <span class="font-bold text-gray-900"><?= e($appName) ?></span>
            </a>
            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                <?php foreach ($navItems as $item): ?>
                    <a href="<?= e(url($item['url'])) ?>" class="hover:text-primary-700 transition-colors"><?= e($item['label']) ?></a>
                <?php endforeach; ?>
            </div>
            <div class="flex items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= e(url('/dashboard')) ?>" class="text-sm font-medium text-primary-700 hover:text-primary-800 transition-colors">Dashboard</a>
                <?php else: ?>
                    <a href="<?= e(url('/login')) ?>" class="bg-primary-700 hover:bg-primary-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">เข้าสู่ระบบ</a>
                <?php endif; ?>
                <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                    <i data-lucide="menu" class="w-5 h-5 text-gray-600"></i>
                </button>
            </div>
        </div>
        <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 bg-white px-4 py-3 space-y-1">
            <?php foreach ($navItems as $item): ?>
                <a href="<?= e(url($item['url'])) ?>" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50"><?= e($item['label']) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>

    <main>
        <?php
        $flashSuccess = $_SESSION['_flash']['success'] ?? null;
        $flashError = $_SESSION['_flash']['error'] ?? null;
        unset($_SESSION['_flash']['success'], $_SESSION['_flash']['error']);
        ?>
        <?php if ($flashSuccess): ?>
            <div class="max-w-4xl mx-auto px-4 pt-20">
                <div class="flex items-center gap-2 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
                    <?= e($flashSuccess) ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($flashError): ?>
            <div class="max-w-4xl mx-auto px-4 pt-20">
                <div class="flex items-center gap-2 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                    <?= e($flashError) ?>
                </div>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-10 px-4 mt-10">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-primary-700 rounded flex items-center justify-center">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-white"></i>
                </div>
                <span class="font-semibold text-white"><?= e($appName) ?></span>
            </div>
            <div class="text-sm">
                &copy; <?= date('Y') ?> <?= e($appName) ?>
            </div>
        </div>
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>
