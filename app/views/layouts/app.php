<?php
/**
 * App layout — sidebar + mobile drawer + topbar + flash messages
 * ตัวแปร: $content, $page_title, $nav (optional custom nav), $user (optional)
 */
$appName = $this->config['app_name'] ?? 'App';
$title = $page_title ?? 'Dashboard';
$user = $_SESSION['user'] ?? null;
$flashSuccess = $_SESSION['_flash']['success'] ?? null;
$flashError = $_SESSION['_flash']['error'] ?? null;
unset($_SESSION['_flash']['success'], $_SESSION['_flash']['error']);

$navItems = $nav ?? [
    ['url' => '/dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
    ['url' => '/contacts', 'icon' => 'mail', 'label' => 'ข้อความติดต่อ'],
    ['url' => '/posts', 'icon' => 'newspaper', 'label' => 'บทความ'],
    ['url' => '/users', 'icon' => 'users', 'label' => 'ผู้ใช้'],
];
if (($user['role'] ?? '') === 'admin') {
    $navItems[] = ['url' => '/logs', 'icon' => 'scroll-text', 'label' => 'Activity Log'];
}
$navItems[] = ['url' => '/profile', 'icon' => 'user-circle', 'label' => 'โปรไฟล์'];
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
<body class="bg-gray-50 min-h-screen">
    <!-- Mobile overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 flex flex-col">
        <div class="h-16 flex items-center gap-3 px-5 border-b border-gray-100">
            <div class="w-9 h-9 bg-primary-700 rounded-lg flex items-center justify-center flex-shrink-0">
                <i data-lucide="layout-dashboard" class="w-5 h-5 text-white"></i>
            </div>
            <span class="font-bold text-gray-800 truncate"><?= e($appName) ?></span>
        </div>
        <nav class="flex-1 overflow-y-auto p-3 space-y-1">
            <?php foreach ($navItems as $item): ?>
                <?php $active = ($currentPath === rtrim($item['url'], '/') || strpos($currentPath, rtrim($item['url'], '/')) === 0); ?>
                <a href="<?= e(url($item['url'])) ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?= $active ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?>">
                    <i data-lucide="<?= e($item['icon']) ?>" class="w-5 h-5 flex-shrink-0"></i>
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="p-3 border-t border-gray-100">
            <div class="flex items-center gap-3 px-2 py-2">
                <div class="w-9 h-9 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center text-sm font-bold flex-shrink-0 overflow-hidden">
                    <?php if (!empty($user['avatar'])): ?>
                        <img src="<?= e(url($user['avatar'])) ?>" alt="" class="w-full h-full object-cover">
                    <?php else: ?>
                        <?= e(mb_substr($user['name'] ?? 'U', 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-sm font-medium text-gray-800 truncate"><?= e($user['name'] ?? '') ?></div>
                    <div class="text-xs text-gray-500 truncate"><?= e($user['role'] ?? '') ?></div>
                </div>
                <a href="<?= e(url('/logout')) ?>" class="text-gray-400 hover:text-red-500" title="ออกจากระบบ">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="lg:pl-64">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center gap-4 px-4 lg:px-8 sticky top-0 z-30">
            <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                <i data-lucide="menu" class="w-5 h-5 text-gray-600"></i>
            </button>
            <h1 class="text-lg font-semibold text-gray-800"><?= e($title) ?></h1>
            <div class="ml-auto flex items-center gap-3">
                <span class="hidden sm:inline text-sm text-gray-500"><?= e($user['name'] ?? '') ?></span>
            </div>
        </header>

        <main class="p-4 lg:p-8">
            <?php if ($flashSuccess): ?>
                <div class="mb-4 flex items-center gap-2 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
                    <?= e($flashSuccess) ?>
                </div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="mb-4 flex items-center gap-2 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                    <?= e($flashError) ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sb = document.getElementById('sidebar');
            const ov = document.getElementById('sidebarOverlay');
            sb.classList.toggle('-translate-x-full');
            ov.classList.toggle('hidden');
        }
        lucide.createIcons();
    </script>
</body>
</html>
