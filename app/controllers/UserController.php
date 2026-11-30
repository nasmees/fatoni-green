<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\AdminLog;

class UserController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $userModel = new User();
        $db = $userModel->getDb();

        $q = trim((string) $this->request('q', ''));
        $role = trim((string) $this->request('role', ''));
        $status = trim((string) $this->request('status', ''));
        $page = max(1, (int) $this->request('page', 1));

        $sql = 'SELECT * FROM users WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (username LIKE ? OR name LIKE ? OR email LIKE ? OR phone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if ($role !== '') {
            $sql .= ' AND role = ?';
            $params[] = $role;
        }
        if ($status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY created_at DESC';

        $users = $db->paginate($sql, $params, 15, $page);

        $this->view('users/index', [
            'users' => $users,
            'q' => $q,
            'role' => $role,
            'status' => $status,
            'flash' => [
                'success' => $this->flash('success'),
                'error' => $this->flash('error'),
            ],
            'page_title' => 'จัดการผู้ใช้',
        ], 'app');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->view('users/form', [
            'user' => null,
            'errors' => $this->errors(),
            'page_title' => 'เพิ่มผู้ใช้',
        ], 'app');
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->verifyCsrfOrAbort();

        $data = $this->validatedInput();
        if ($data === null) {
            $this->redirect('/users/create');
            return;
        }

        $userModel = new User();
        if ($userModel->usernameExists($data['username'])) {
            $this->withErrors(['username' => 'ชื่อผู้ใช้นี้ถูกใช้แล้ว']);
            $this->redirect('/users/create');
            return;
        }
        if (!empty($data['email']) && $userModel->emailExists($data['email'])) {
            $this->withErrors(['email' => 'อีเมลนี้ถูกใช้แล้ว']);
            $this->redirect('/users/create');
            return;
        }

        $id = $userModel->create($data);
        AdminLog::log((int) $_SESSION['user_id'], 'user_create', 'user', $id, $data['username']);
        $this->flash('success', 'เพิ่มผู้ใช้เรียบร้อย');
        $this->redirect('/users');
    }

    public function edit($id): void
    {
        $this->requireAdmin();
        $user = (new User())->find((int) $id);
        if (!$user) {
            $this->flash('error', 'ไม่พบผู้ใช้');
            $this->redirect('/users');
            return;
        }
        $this->view('users/form', [
            'user' => $user,
            'errors' => $this->errors(),
            'page_title' => 'แก้ไขผู้ใช้',
        ], 'app');
    }

    public function update($id): void
    {
        $this->requireAdmin();
        $this->verifyCsrfOrAbort();

        $userModel = new User();
        $user = $userModel->find((int) $id);
        if (!$user) {
            $this->flash('error', 'ไม่พบผู้ใช้');
            $this->redirect('/users');
            return;
        }

        $data = $this->validatedInput($user);
        if ($data === null) {
            $this->redirect('/users/' . (int) $id . '/edit');
            return;
        }

        // กันลบ admin คนสุดท้าย / ระงับตัวเอง
        if (($user['role'] ?? '') === 'admin' && (($data['role'] ?? 'user') !== 'admin' || ($data['status'] ?? 'active') !== 'active')) {
            if ($this->countActiveAdmins() <= 1) {
                $this->withErrors(['role' => 'ต้องมี admin ที่ active อย่างน้อย 1 คน']);
                $this->redirect('/users/' . (int) $id . '/edit');
                return;
            }
        }
        if ((int) $id === (int) $_SESSION['user_id'] && ($data['status'] ?? 'active') !== 'active') {
            $this->withErrors(['status' => 'ไม่สามารถระงับบัญชีตัวเองได้']);
            $this->redirect('/users/' . (int) $id . '/edit');
            return;
        }

        $userModel->update((int) $id, $data);
        AdminLog::log((int) $_SESSION['user_id'], 'user_update', 'user', (int) $id, $data['username']);
        $this->flash('success', 'อัปเดตผู้ใช้เรียบร้อย');
        $this->redirect('/users');
    }

    public function destroy($id): void
    {
        $this->requireAdmin();
        $this->verifyCsrfOrAbort();

        $id = (int) $id;
        if ($id === (int) $_SESSION['user_id']) {
            $this->flash('error', 'ไม่สามารถลบบัญชีตัวเองได้');
            $this->redirect('/users');
            return;
        }

        $userModel = new User();
        $user = $userModel->find($id);
        if (!$user) {
            $this->flash('error', 'ไม่พบผู้ใช้');
            $this->redirect('/users');
            return;
        }
        if (($user['role'] ?? '') === 'admin' && $this->countActiveAdmins() <= 1) {
            $this->flash('error', 'ต้องมี admin อย่างน้อย 1 คน ห้ามลบ');
            $this->redirect('/users');
            return;
        }

        $userModel->delete($id);
        AdminLog::log((int) $_SESSION['user_id'], 'user_delete', 'user', $id, $user['username']);
        $this->flash('success', 'ลบผู้ใช้เรียบร้อย');
        $this->redirect('/users');
    }

    public function export(): void
    {
        $this->requireAdmin();

        $userModel = new User();
        $db = $userModel->getDb();

        $q = trim((string) $this->request('q', ''));
        $role = trim((string) $this->request('role', ''));
        $status = trim((string) $this->request('status', ''));

        $sql = 'SELECT username, name, email, phone, role, status, last_login_at, created_at FROM users WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (username LIKE ? OR name LIKE ? OR email LIKE ? OR phone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if ($role !== '') {
            $sql .= ' AND role = ?';
            $params[] = $role;
        }
        if ($status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY created_at DESC';

        $rows = $db->fetchAll($sql, $params);

        AdminLog::log((int) $_SESSION['user_id'], 'user_export', 'user', null, count($rows) . ' rows');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="users-' . date('Ymd-His') . '.csv"');

        $out = fopen('php://output', 'w');
        // BOM ให้ Excel เปิดภาษาไทยถูกต้อง
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['username', 'name', 'email', 'phone', 'role', 'status', 'last_login_at', 'created_at']);
        foreach ($rows as $r) {
            fputcsv($out, $r);
        }
        fclose($out);
        exit;
    }

    private function countActiveAdmins(): int
    {
        return (int) ((new User())->getDb()->fetchOne("SELECT COUNT(*) c FROM users WHERE role = 'admin' AND status = 'active'")['c'] ?? 0);
    }

    /**
     * Validate + normalize input; คืน null ถ้า invalid (errors ถูก set ใน session แล้ว)
     */
    private function validatedInput(?array $existing = null): ?array
    {
        $username = trim((string) $this->input('username', ''));
        $name = trim((string) $this->input('name', ''));
        $email = trim((string) $this->input('email', ''));
        $phone = trim((string) $this->input('phone', ''));
        $role = (string) $this->input('role', 'user');
        $status = (string) $this->input('status', 'active');
        $password = (string) $this->input('password', '');

        $errors = [];
        if ($username === '' || !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
            $errors['username'] = 'ชื่อผู้ใช้ต้องเป็น a-z, 0-9, _ . - ยาว 3-50 ตัว';
        }
        if ($name === '') {
            $errors['name'] = 'กรุณากรอกชื่อ-นามสกุล';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
        }
        if (!in_array($role, ['admin', 'user'], true)) {
            $role = 'user';
        }
        if (!in_array($status, ['active', 'suspended'], true)) {
            $status = 'active';
        }
        if ($existing === null && strlen($password) < 6) {
            $errors['password'] = 'รหัสผ่านต้องอย่างน้อย 6 ตัวอักษร';
        }
        if ($existing !== null && $password !== '' && strlen($password) < 6) {
            $errors['password'] = 'รหัสผ่านต้องอย่างน้อย 6 ตัวอักษร';
        }

        if (!empty($errors)) {
            $this->withErrors($errors);
            return null;
        }

        $userModel = new User();
        $exceptId = $existing ? (int) $existing['id'] : 0;
        if ($userModel->usernameExists($username, $exceptId)) {
            $this->withErrors(['username' => 'ชื่อผู้ใช้นี้ถูกใช้แล้ว']);
            return null;
        }
        if ($email !== '' && $userModel->emailExists($email, $exceptId)) {
            $this->withErrors(['email' => 'อีเมลนี้ถูกใช้แล้ว']);
            return null;
        }

        $data = [
            'username' => $username,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'role' => $role,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        return $data;
    }
}
