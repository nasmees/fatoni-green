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

$router->notFound(function () {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="th"><head><meta charset="UTF-8"><title>404</title>'
        . '<script src="https://cdn.tailwindcss.com"></script></head>'
        . '<body class="min-h-screen flex items-center justify-center bg-gray-50">'
        . '<div class="text-center"><h1 class="text-6xl font-bold text-gray-300">404</h1>'
        . '<p class="text-gray-500 mt-2">ไม่พบหน้าที่ต้องการ</p>'
        . '<a href="' . e(url('/dashboard')) . '" class="inline-block mt-4 text-primary-700 hover:underline">กลับหน้าหลัก</a>'
        . '</div></body></html>';
});

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'] ?? '/');
