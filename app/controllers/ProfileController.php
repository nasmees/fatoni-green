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
}
