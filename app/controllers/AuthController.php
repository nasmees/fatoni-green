<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\AdminLog;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }
        $this->view('auth/login', [
            'errors' => $this->errors(),
        ], 'guest');
    }

    public function login(): void
    {
        $this->verifyCsrfOrAbort();

        // Rate limit: ผิดเกิน 5 ครั้งใน 10 นาที → ล็อก 10 นาที
        $now = time();
        $attempts = $_SESSION['_login_attempts'] ?? ['count' => 0, 'first' => 0, 'locked_until' => 0];
        if (($attempts['locked_until'] ?? 0) > $now) {
            $mins = (int) ceil(($attempts['locked_until'] - $now) / 60);
            $this->withErrors(['login' => "พยายามเข้าสู่ระบบผิดหลายครั้ง กรุณารออีก {$mins} นาที"]);
            $this->redirect('/login');
            return;
        }
        if (($attempts['first'] ?? 0) > 0 && ($now - $attempts['first']) > 600) {
            $attempts = ['count' => 0, 'first' => 0, 'locked_until' => 0];
        }

        $username = trim((string) $this->input('username', ''));
        $password = (string) $this->input('password', '');

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $attempts['count'] = ($attempts['count'] ?? 0) + 1;
            if ($attempts['count'] === 1) {
                $attempts['first'] = $now;
            }
            if ($attempts['count'] >= 5) {
                $attempts['locked_until'] = $now + 600;
                $attempts['count'] = 0;
                $attempts['first'] = 0;
                AdminLog::log(null, 'login_locked', 'user', null, 'username: ' . $username);
            }
            $_SESSION['_login_attempts'] = $attempts;
            AdminLog::log(null, 'login_failed', 'user', null, 'username: ' . $username);
            $this->withErrors(['login' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
            $this->redirect('/login');
            return;
        }

        // login สำเร็จ → reset attempts
        unset($_SESSION['_login_attempts']);

        if (($user['status'] ?? 'active') !== 'active') {
            $this->withErrors(['login' => 'บัญชีนี้ถูกระงับการใช้งาน']);
            $this->redirect('/login');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'name' => $user['name'],
            'role' => $user['role'],
            'avatar' => $user['avatar'] ?? null,
        ];

        $userModel->touchLogin((int) $user['id']);
        AdminLog::log((int) $user['id'], 'login', 'user', (int) $user['id']);

        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        $this->redirect('/login');
    }
}
