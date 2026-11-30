<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminLog;

class LogController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $logModel = new AdminLog();
        $db = $logModel->getDb();

        $action = trim((string) $this->request('action', ''));
        $page = max(1, (int) $this->request('page', 1));

        $sql = 'SELECT l.*, u.username, u.name AS user_name
                FROM admin_logs l
                LEFT JOIN users u ON u.id = l.admin_id
                WHERE 1=1';
        $params = [];
        if ($action !== '') {
            $sql .= ' AND l.action = ?';
            $params[] = $action;
        }
        $sql .= ' ORDER BY l.created_at DESC';

        $logs = $db->paginate($sql, $params, 20, $page);
        $actions = $db->fetchAll('SELECT DISTINCT action FROM admin_logs ORDER BY action');

        $this->view('logs/index', [
            'logs' => $logs,
            'actions' => array_column($actions, 'action'),
            'action' => $action,
            'page_title' => 'Activity Log',
        ], 'app');
    }
}
