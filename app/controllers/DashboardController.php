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

        // ข้อมูล chart: ยอดรายเดือนย้อนหลัง 6 เดือน (users + contacts)
        $monthlyUsers = $db->fetchAll(
            "SELECT strftime('%Y-%m', created_at) ym, COUNT(*) c FROM users
             WHERE created_at >= datetime('now', 'localtime', '-6 months')
             GROUP BY ym ORDER BY ym"
        );
        $monthlyContacts = $db->fetchAll(
            "SELECT strftime('%Y-%m', created_at) ym, COUNT(*) c FROM contacts
             WHERE created_at >= datetime('now', 'localtime', '-6 months')
             GROUP BY ym ORDER BY ym"
        );
        // map ym => count
        $userMap = [];
        foreach ($monthlyUsers as $r) {
            $userMap[$r['ym']] = (int) $r['c'];
        }
        $contactMap = [];
        foreach ($monthlyContacts as $r) {
            $contactMap[$r['ym']] = (int) $r['c'];
        }
        $labels = array_unique(array_merge(array_keys($userMap), array_keys($contactMap)));
        sort($labels);
        $chartData = [
            'labels' => $labels,
            'users' => array_map(function ($ym) use ($userMap) { return $userMap[$ym] ?? 0; }, $labels),
            'contacts' => array_map(function ($ym) use ($contactMap) { return $contactMap[$ym] ?? 0; }, $labels),
        ];

        $this->view('dashboard/index', [
            'stats' => $stats,
            'recent' => $recent,
            'chart' => $chartData,
            'flash' => [
                'success' => $this->flash('success'),
                'error' => $this->flash('error'),
            ],
            'page_title' => 'Dashboard',
        ], 'app');
    }
}
