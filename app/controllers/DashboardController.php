<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $userModel = new User();
        $db = $userModel->getDb();

        $stats = [
            'total_users' => (int) ($db->fetchOne("SELECT COUNT(*) c FROM users")['c'] ?? 0),
            'active_users' => (int) ($db->fetchOne("SELECT COUNT(*) c FROM users WHERE status = 'active'")['c'] ?? 0),
            'admins' => (int) ($db->fetchOne("SELECT COUNT(*) c FROM users WHERE role = 'admin'")['c'] ?? 0),
            'new_contacts' => (int) ($db->fetchOne("SELECT COUNT(*) c FROM contacts WHERE status = 'new'")['c'] ?? 0),
            'posts' => (int) ($db->fetchOne("SELECT COUNT(*) c FROM posts")['c'] ?? 0),
        ];

        $recent = $db->fetchAll('SELECT id, username, name, role, status, last_login_at, created_at FROM users ORDER BY created_at DESC LIMIT 5');

        $this->view('dashboard/index', [
            'stats' => $stats,
            'recent' => $recent,
            'flash' => [
                'success' => $this->flash('success'),
                'error' => $this->flash('error'),
            ],
            'page_title' => 'Dashboard',
        ], 'app');
    }
}
