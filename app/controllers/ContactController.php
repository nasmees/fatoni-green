<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;
use App\Models\AdminLog;

class ContactController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $contactModel = new Contact();
        $db = $contactModel->getDb();

        $q = trim((string) $this->request('q', ''));
        $status = trim((string) $this->request('status', ''));
        $page = max(1, (int) $this->request('page', 1));

        $sql = 'SELECT * FROM contacts WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ? OR message LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like, $like);
        }
        if ($status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY created_at DESC';

        $contacts = $db->paginate($sql, $params, 15, $page);
        $newCount = (int) ($db->fetchOne("SELECT COUNT(*) c FROM contacts WHERE status = 'new'")['c'] ?? 0);

        $this->view('contacts/index', [
            'contacts' => $contacts,
            'newCount' => $newCount,
            'q' => $q,
            'status' => $status,
            'flash' => [
                'success' => $this->flash('success'),
                'error' => $this->flash('error'),
            ],
            'page_title' => 'ข้อความติดต่อ',
        ], 'app');
    }

    public function updateStatus($id): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrAbort();

        $id = (int) $id;
        $status = (string) $this->input('status', 'new');
        if (!in_array($status, ['new', 'read', 'replied'], true)) {
            $status = 'new';
        }

        (new Contact())->update($id, ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
        AdminLog::log((int) $_SESSION['user_id'], 'contact_status', 'contact', $id, $status);
        $this->redirect('/contacts');
    }

    public function destroy($id): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrAbort();

        $id = (int) $id;
        (new Contact())->delete($id);
        AdminLog::log((int) $_SESSION['user_id'], 'contact_delete', 'contact', $id);
        $this->flash('success', 'ลบข้อความเรียบร้อย');
        $this->redirect('/contacts');
    }
}
