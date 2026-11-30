<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Models\User;
use App\Models\AdminLog;

class PasswordResetController extends Controller
{
    public function showForgot(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }
        $this->view('auth/forgot', [
            'errors' => $this->errors(),
        ], 'guest');
    }

    public function sendReset(): void
    {
        $this->verifyCsrfOrAbort();

        $email = trim((string) $this->input('email', ''));

        // กัน spam: จำกัด 3 ครั้ง/ชม ต่อ session
        $attempts = $_SESSION['_reset_attempts'] ?? ['count' => 0, 'first' => 0];
        $now = time();
        if (($attempts['first'] ?? 0) > 0 && ($now - $attempts['first']) > 3600) {
            $attempts = ['count' => 0, 'first' => 0];
        }
        if (($attempts['count'] ?? 0) >= 3) {
            $this->withErrors(['email' => 'ขอรหัสผ่านใหม่บ่อยเกินไป กรุณารอ 1 ชั่วโมง']);
            $this->redirect('/forgot-password');
            return;
        }
        $attempts['count'] = ($attempts['count'] ?? 0) + 1;
        if ($attempts['count'] === 1) {
            $attempts['first'] = $now;
        }
        $_SESSION['_reset_attempts'] = $attempts;

        // ตอบข้อความเดียวกันเสมอ ไม่บอกว่าอีเมลมีในระบบหรือไม่
        $sent = false;
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $user = (new User())->findByEmail($email);
            if ($user && ($user['status'] ?? 'active') === 'active') {
                $sent = $this->createAndSendToken($user, $email);
            }
        }

        AdminLog::log(null, 'password_reset_request', 'user', null, $email);

        if (!$sent) {
            // ไม่ว่าอีเมลจะมีจริงหรือไม่ ก็แสดงข้อความเดียวกัน
        }
        $this->flash('success', 'หากอีเมลนี้มีอยู่ในระบบ เราได้ส่งลิงก์รีเซ็ตรหัสผ่านให้แล้ว กรุณาตรวจสอบกล่องจดหมาย');
        $this->redirect('/login');
    }

    public function showReset(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }
        $token = (string) $this->request('token', '');
        $reset = $token !== '' ? $this->findValidToken($token) : null;

        $this->view('auth/reset', [
            'token' => $token,
            'valid' => $reset !== null,
            'errors' => $this->errors(),
        ], 'guest');
    }

    public function reset(): void
    {
        $this->verifyCsrfOrAbort();

        $token = (string) $this->input('token', '');
        $password = (string) $this->input('password', '');
        $passwordConfirm = (string) $this->input('password_confirm', '');

        $reset = $this->findValidToken($token);
        if (!$reset) {
            $this->withErrors(['token' => 'ลิงก์หมดอายุหรือไม่ถูกต้อง กรุณาขอลิงก์ใหม่']);
            $this->redirect('/forgot-password');
            return;
        }

        if (strlen($password) < 6) {
            $this->withErrors(['password' => 'รหัสผ่านต้องอย่างน้อย 6 ตัวอักษร']);
            $this->redirect('/reset-password?token=' . urlencode($token));
            return;
        }
        if ($password !== $passwordConfirm) {
            $this->withErrors(['password_confirm' => 'รหัสผ่านไม่ตรงกัน']);
            $this->redirect('/reset-password?token=' . urlencode($token));
            return;
        }

        $user = (new User())->findByEmail($reset['email']);
        if (!$user) {
            $this->withErrors(['token' => 'ไม่พบบัญชีผู้ใช้']);
            $this->redirect('/forgot-password');
            return;
        }

        (new User())->update((int) $user['id'], [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // ใช้ token ได้ครั้งเดียว
        $db = (new User())->getDb();
        $db->update('password_resets', ['used_at' => date('Y-m-d H:i:s')], 'id = ?', [(int) $reset['id']]);

        AdminLog::log((int) $user['id'], 'password_reset', 'user', (int) $user['id']);

        $this->flash('success', 'รีเซ็ตรหัสผ่านเรียบร้อย กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่');
        $this->redirect('/login');
    }

    private function createAndSendToken(array $user, string $email): bool
    {
        $token = bin2hex(random_bytes(32));
        $db = (new User())->getDb();

        // ลบ token เก่าที่ยังไม่ใช้ของอีเมลนี้
        $db->query('DELETE FROM password_resets WHERE email = ? AND used_at IS NULL', [$email]);

        $db->insert('password_resets', [
            'email' => $email,
            'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ]);

        $link = url('/reset-password?token=' . $token);
        $appName = $this->config['app_name'] ?? 'App';
        $body = "มีคำขอรีเซ็ตรหัสผ่านสำหรับบัญชี {$email} บน {$appName}\n\n"
            . "คลิกลิงก์นี้เพื่อตั้งรหัสผ่านใหม่ (หมดอายุใน 1 ชั่วโมง):\n{$link}\n\n"
            . "หากคุณไม่ได้เป็นผู้ขอ กรุณาเพิกเฉยอีเมลนี้\n";

        return Mailer::send($email, "[{$appName}] รีเซ็ตรหัสผ่าน", $body);
    }

    private function findValidToken(string $token): ?array
    {
        if ($token === '') {
            return null;
        }
        $db = (new User())->getDb();
        $row = $db->fetchOne(
            "SELECT * FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > datetime('now', 'localtime') ORDER BY id DESC LIMIT 1",
            [hash('sha256', $token)]
        );
        return $row ?: null;
    }
}
