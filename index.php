<?php
require __DIR__ . '/app/core/bootstrap.php';

use App\Core\Router;

$router = new Router();
$router->setBasePath(function_exists('app_base_path') ? app_base_path() : '');

// Public site
$router->get('/', function () {
    (new \App\Controllers\HomeController())->index();
});
$router->get('/home', function () {
    (new \App\Controllers\HomeController())->index();
});
$router->post('/contact', function () {
    (new \App\Controllers\HomeController())->contact();
});

// Auth
$router->get('/login', function () {
    (new \App\Controllers\AuthController())->showLogin();
});
$router->post('/login', function () {
    (new \App\Controllers\AuthController())->login();
});
$router->get('/logout', function () {
    (new \App\Controllers\AuthController())->logout();
});

// Password reset
$router->get('/forgot-password', function () {
    (new \App\Controllers\PasswordResetController())->showForgot();
});
$router->post('/forgot-password', function () {
    (new \App\Controllers\PasswordResetController())->sendReset();
});
$router->get('/reset-password', function () {
    (new \App\Controllers\PasswordResetController())->showReset();
});
$router->post('/reset-password', function () {
    (new \App\Controllers\PasswordResetController())->reset();
});

// Dashboard
$router->get('/dashboard', function () {
    (new \App\Controllers\DashboardController())->index();
});

// Users (admin only — enforced ใน controller)
$router->get('/users', function () {
    (new \App\Controllers\UserController())->index();
});
$router->get('/users/create', function () {
    (new \App\Controllers\UserController())->create();
});
$router->post('/users', function () {
    (new \App\Controllers\UserController())->store();
});
$router->get('/users/{id}/edit', function ($id) {
    (new \App\Controllers\UserController())->edit($id);
});
$router->post('/users/{id}', function ($id) {
    (new \App\Controllers\UserController())->update($id);
});
$router->post('/users/{id}/delete', function ($id) {
    (new \App\Controllers\UserController())->destroy($id);
});
$router->get('/users/export', function () {
    (new \App\Controllers\UserController())->export();
});

// Contacts (ข้อความจากฟอร์มหน้าบ้าน)
$router->get('/contacts', function () {
    (new \App\Controllers\ContactController())->index();
});
$router->post('/contacts/{id}/status', function ($id) {
    (new \App\Controllers\ContactController())->updateStatus($id);
});
$router->post('/contacts/{id}/delete', function ($id) {
    (new \App\Controllers\ContactController())->destroy($id);
});

// Posts (ตัวอย่างโมดูล content — search/filter/pagination/CRUD)
$router->get('/posts', function () {
    (new \App\Controllers\PostController())->index();
});
$router->get('/posts/create', function () {
    (new \App\Controllers\PostController())->create();
});
$router->post('/posts', function () {
    (new \App\Controllers\PostController())->store();
});
$router->get('/posts/{id}/edit', function ($id) {
    (new \App\Controllers\PostController())->edit($id);
});
$router->post('/posts/{id}', function ($id) {
    (new \App\Controllers\PostController())->update($id);
});
$router->post('/posts/{id}/delete', function ($id) {
    (new \App\Controllers\PostController())->destroy($id);
});

// Activity log (admin only — enforced ใน controller)
$router->get('/logs', function () {
    (new \App\Controllers\LogController())->index();
});

// Profile (user แก้ข้อมูลตัวเอง)
$router->get('/profile', function () {
    (new \App\Controllers\ProfileController())->edit();
});
$router->post('/profile', function () {
    (new \App\Controllers\ProfileController())->update();
});
$router->post('/profile/avatar', function () {
    (new \App\Controllers\ProfileController())->avatar();
});

$router->notFound(function () {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="th"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<title>404 — ไม่พบหน้าที่ต้องการ</title>'
        . '<script src="https://cdn.tailwindcss.com"></script>'
        . '<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">'
        . '<script>tailwind.config={theme:{extend:{colors:{primary:{50:"#f0f9f4",100:"#dcf2e7",200:"#b9e4d0",300:"#8dd3b4",400:"#5cb894",500:"#2f9c74",600:"#147a58",700:"#0B5D3B",800:"#094a2f",900:"#063a24",950:"#042a19"}}}}}</script>'
        . '<style>body{font-family:"Noto Sans Thai",sans-serif}</style></head>'
        . '<body class="min-h-screen bg-gradient-to-br from-primary-50 via-white to-primary-100 flex items-center justify-center p-4">'
        . '<div class="text-center max-w-md">'
        . '<div class="text-8xl font-extrabold text-primary-200 mb-2">404</div>'
        . '<h1 class="text-2xl font-bold text-gray-800 mb-2">ไม่พบหน้าที่ต้องการ</h1>'
        . '<p class="text-gray-500 text-sm mb-8">ลิงก์อาจหมดอายุ หรือหน้าถูกย้าย/ลบไปแล้ว</p>'
        . '<div class="flex flex-col sm:flex-row gap-3 justify-center">'
        . '<a href="' . e(url('/')) . '" class="bg-primary-700 hover:bg-primary-800 text-white font-medium px-6 py-2.5 rounded-lg transition text-sm">กลับหน้าแรก</a>'
        . '<a href="' . e(url('/dashboard')) . '" class="border border-primary-700 text-primary-700 font-medium px-6 py-2.5 rounded-lg hover:bg-primary-50 transition text-sm">ไป Dashboard</a>'
        . '</div></div></body></html>';
});

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'] ?? '/');
