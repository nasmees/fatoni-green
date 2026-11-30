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

        $username = trim((string) $this->input('username', ''));
        $password = (string) $this->input('password', '');

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            AdminLog::log(null, 'login_failed', 'user', null, 'username: ' . $username);
            $this->withErrors(['login' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
            $this->redirect('/login');
            return;
        }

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
