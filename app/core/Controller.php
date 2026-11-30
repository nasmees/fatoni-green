<?php
namespace App\Core;

class Controller
{
    /** @var array */
    protected $config;

    public function __construct()
    {
        $this->config = require dirname(__DIR__) . '/config/config.php';
    }

    protected function view($path, array $data = [], $layout = null)
    {
        $view = View::make($path, $data);
        if ($layout) {
            $view->layout($layout);
        }
        $view->render();
    }

    protected function redirect($url, $statusCode = 302)
    {
        if (!preg_match('#^https?://#i', $url) && function_exists('url') && isset($url[0]) && $url[0] === '/') {
            $url = url($url);
        }
        header('Location: ' . $url, true, (int) $statusCode);
        exit;
    }

    protected function json(array $data, $statusCode = 200)
    {
        http_response_code((int) $statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function request($key, $default = null)
    {
        return $_REQUEST[$key] ?? $default;
    }

    protected function input($key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    protected function flash($key, $value = null)
    {
        if ($value === null) {
            $message = $_SESSION['_flash'][$key] ?? null;
            unset($_SESSION['_flash'][$key]);
            return $message;
        }
        $_SESSION['_flash'][$key] = $value;
    }

    protected function withErrors(array $errors)
    {
        $_SESSION['_errors'] = $errors;
    }

    protected function errors()
    {
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        return $errors;
    }

    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    protected function currentUser()
    {
        return $_SESSION['user'] ?? null;
    }

    protected function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    protected function requireRole(array $roles)
    {
        $this->requireAuth();
        $role = $_SESSION['user']['role'] ?? 'user';
        if (!in_array($role, $roles, true)) {
            $this->redirect('/dashboard');
        }
    }

    protected function requireAdmin()
    {
        $this->requireRole(['admin']);
    }

    protected function validateCsrf(): bool
    {
        $token = (string) $this->input('_csrf', '');
        return isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
    }

    protected function verifyCsrfOrAbort(): void
    {
        if (!$this->validateCsrf()) {
            $this->flash('error', 'คำขอไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
        }
    }
}
