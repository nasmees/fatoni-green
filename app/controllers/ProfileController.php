<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\AdminLog;

class ProfileController extends Controller
{
    public function edit(): void
    {
        $this->requireAuth();

        $user = (new User())->find((int) $_SESSION['user_id']);
        if (!$user) {
            $this->redirect('/login');
            return;
        }

        $this->view('profile/form', [
            'user' => $user,
            'errors' => $this->errors(),
            'page_title' => 'โปรไฟล์ของฉัน',
        ], 'app');
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrAbort();

        $id = (int) $_SESSION['user_id'];
        $userModel = new User();
        $user = $userModel->find($id);
        if (!$user) {
            $this->redirect('/login');
            return;
        }

        $name = trim((string) $this->input('name', ''));
        $email = trim((string) $this->input('email', ''));
        $phone = trim((string) $this->input('phone', ''));
        $currentPassword = (string) $this->input('current_password', '');
        $newPassword = (string) $this->input('new_password', '');

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'กรุณากรอกชื่อ-นามสกุล';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
        }
        if ($newPassword !== '' && strlen($newPassword) < 6) {
            $errors['new_password'] = 'รหัสผ่านใหม่ต้องอย่างน้อย 6 ตัวอักษร';
        }
        if ($newPassword !== '' && !password_verify($currentPassword, $user['password_hash'])) {
            $errors['current_password'] = 'รหัสผ่านปัจจุบันไม่ถูกต้อง';
        }
        if ($email !== '' && $userModel->emailExists($email, $id)) {
            $errors['email'] = 'อีเมลนี้ถูกใช้แล้ว';
        }

        if (!empty($errors)) {
            $this->withErrors($errors);
            $this->redirect('/profile');
            return;
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($newPassword !== '') {
            $data['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
            // เปลี่ยนรหัสผ่านแล้วให้ login ใหม่ทุก session อื่น (รักษา session ปัจจุบัน)
            AdminLog::log($id, 'password_change', 'user', $id);
        }

        $userModel->update($id, $data);

        // sync session display name
        $_SESSION['user']['name'] = $name;

        $this->flash('success', 'อัปเดตโปรไฟล์เรียบร้อย');
        $this->redirect('/profile');
    }

    public function avatar(): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrAbort();

        $id = (int) $_SESSION['user_id'];
        $userModel = new User();
        $user = $userModel->find($id);
        if (!$user) {
            $this->redirect('/login');
            return;
        }

        if (empty($_FILES['avatar']) || ($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $code = $_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE;
            $msg = 'กรุณาเลือกไฟล์รูป';
            if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
                $msg = 'ไฟล์ใหญ่เกินกำหนด (สูงสุด 2MB)';
            } elseif ($code !== UPLOAD_ERR_NO_FILE) {
                $msg = 'อัปโหลดไม่สำเร็จ (code ' . $code . ')';
            }
            $this->withErrors(['avatar' => $msg]);
            $this->redirect('/profile');
            return;
        }

        $file = $_FILES['avatar'];
        $maxBytes = 2 * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            $this->withErrors(['avatar' => 'ไฟล์ใหญ่เกินกำหนด (สูงสุด 2MB)']);
            $this->redirect('/profile');
            return;
        }

        // ตรวจชนิดไฟล์จาก content จริง ไม่เชื่อ extension
        $info = @getimagesize($file['tmp_name']);
        $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        if ($info === false || !isset($allowed[$info[2]])) {
            $this->withErrors(['avatar' => 'รองรับเฉพาะไฟล์รูป JPG, PNG, GIF, WebP']);
            $this->redirect('/profile');
            return;
        }
        $ext = $allowed[$info[2]];

        $uploadDir = dirname(__DIR__, 2) . '/uploads/avatars';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }

        $filename = 'u' . $id . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $dest = $uploadDir . '/' . $filename;
        if (!@move_uploaded_file($file['tmp_name'], $dest)) {
            $this->withErrors(['avatar' => 'บันทึกไฟล์ไม่สำเร็จ']);
            $this->redirect('/profile');
            return;
        }

        // ลบไฟล์เก่า
        $old = (string) ($user['avatar'] ?? '');
        if ($old !== '') {
            $oldPath = dirname(__DIR__, 2) . '/' . ltrim(str_replace('\\', '/', $old), '/');
            if (strpos($oldPath, $uploadDir) === 0 && is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $relPath = 'uploads/avatars/' . $filename;
        $userModel->update($id, ['avatar' => $relPath, 'updated_at' => date('Y-m-d H:i:s')]);
        $_SESSION['user']['avatar'] = $relPath;

        AdminLog::log($id, 'avatar_update', 'user', $id);
        $this->flash('success', 'อัปเดตรูปโปรไฟล์เรียบร้อย');
        $this->redirect('/profile');
    }
}
