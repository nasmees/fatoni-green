<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\AdminLog;

class PostController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $postModel = new Post();
        $db = $postModel->getDb();

        $q = trim((string) $this->request('q', ''));
        $status = trim((string) $this->request('status', ''));
        $page = max(1, (int) $this->request('page', 1));

        $sql = 'SELECT p.*, u.name AS author_name
                FROM posts p
                LEFT JOIN users u ON u.id = p.created_by
                WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (p.title LIKE ? OR p.content LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like);
        }
        if ($status !== '') {
            $sql .= ' AND p.status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY p.created_at DESC';

        $posts = $db->paginate($sql, $params, 15, $page);

        $this->view('posts/index', [
            'posts' => $posts,
            'q' => $q,
            'status' => $status,
            'flash' => [
                'success' => $this->flash('success'),
                'error' => $this->flash('error'),
            ],
            'page_title' => 'บทความ',
        ], 'app');
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('posts/form', [
            'post' => null,
            'errors' => $this->errors(),
            'page_title' => 'เขียนบทความ',
        ], 'app');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrAbort();

        $data = $this->validatedInput();
        if ($data === null) {
            $this->redirect('/posts/create');
            return;
        }

        $data['created_by'] = (int) $_SESSION['user_id'];
        $id = (new Post())->create($data);
        AdminLog::log((int) $_SESSION['user_id'], 'post_create', 'post', $id, $data['title']);
        $this->flash('success', 'สร้างบทความเรียบร้อย');
        $this->redirect('/posts');
    }

    public function edit($id): void
    {
        $this->requireAuth();
        $post = (new Post())->find((int) $id);
        if (!$post) {
            $this->flash('error', 'ไม่พบบทความ');
            $this->redirect('/posts');
            return;
        }
        $this->view('posts/form', [
            'post' => $post,
            'errors' => $this->errors(),
            'page_title' => 'แก้ไขบทความ',
        ], 'app');
    }

    public function update($id): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrAbort();

        $postModel = new Post();
        if (!$postModel->find((int) $id)) {
            $this->flash('error', 'ไม่พบบทความ');
            $this->redirect('/posts');
            return;
        }

        $data = $this->validatedInput();
        if ($data === null) {
            $this->redirect('/posts/' . (int) $id . '/edit');
            return;
        }

        $postModel->update((int) $id, $data);
        AdminLog::log((int) $_SESSION['user_id'], 'post_update', 'post', (int) $id, $data['title']);
        $this->flash('success', 'อัปเดตบทความเรียบร้อย');
        $this->redirect('/posts');
    }

    public function destroy($id): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrAbort();

        $id = (int) $id;
        $post = (new Post())->find($id);
        (new Post())->delete($id);
        AdminLog::log((int) $_SESSION['user_id'], 'post_delete', 'post', $id, $post['title'] ?? null);
        $this->flash('success', 'ลบบทความเรียบร้อย');
        $this->redirect('/posts');
    }

    private function validatedInput(): ?array
    {
        $title = trim((string) $this->input('title', ''));
        $slug = trim((string) $this->input('slug', ''));
        $content = trim((string) $this->input('content', ''));
        $status = (string) $this->input('status', 'draft');

        $errors = [];
        if ($title === '') {
            $errors['title'] = 'กรุณากรอกหัวข้อบทความ';
        }
        if (!in_array($status, ['draft', 'published'], true)) {
            $status = 'draft';
        }
        if ($slug === '') {
            $slug = $this->slugify($title);
        }

        if (!empty($errors)) {
            $this->withErrors($errors);
            return null;
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    }

    private function slugify(string $text): string
    {
        $text = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
        $text = preg_replace('/[^a-z0-9\x{0E00}-\x{0E7F}]+/u', '-', $text);
        return trim((string) $text, '-');
    }
}
