<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Contact;
use App\Models\User;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'page_title' => 'หน้าแรก',
        ], 'public');
    }

    public function contact(): void
    {
        $this->verifyCsrfOrAbort();

        $name = trim((string) $this->input('name', ''));
        $email = trim((string) $this->input('email', ''));
        $phone = trim((string) $this->input('phone', ''));
        $subject = trim((string) $this->input('subject', ''));
        $message = trim((string) $this->input('message', ''));

        $errors = [];
        if ($name === '') {
            $errors[] = 'กรุณากรอกชื่อ';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
        }
        if ($message === '') {
            $errors[] = 'กรุณากรอกข้อความ';
        }

        // honeypot — บอทมักจะ fill field ที่ซ่อนอยู่
        if (!empty($_POST['website'])) {
            $this->flash('success', 'ส่งข้อความเรียบร้อย ขอบคุณที่ติดต่อเรา');
            $this->redirect('/#contact');
            return;
        }

        if (!empty($errors)) {
            $this->flash('error', implode(' · ', $errors));
            $this->redirect('/#contact');
            return;
        }

        (new Contact())->create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message,
            'status' => 'new',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        $this->notifyAdmin($name, $email, $phone, $subject, $message);

        $this->flash('success', 'ส่งข้อความเรียบร้อย ขอบคุณที่ติดต่อเรา');
        $this->redirect('/#contact');
    }

    /** แจ้งเตือนแอดมินทางอีเมลเมื่อมีข้อความติดต่อใหม่ */
    private function notifyAdmin(string $name, string $email, string $phone, string $subject, string $message): void
    {
        $config = $this->config;
        $to = trim((string) ($config['mail_to'] ?? ''));
        if ($to === '') {
            $admin = (new User())->getDb()->fetchOne("SELECT email FROM users WHERE role = 'admin' AND status = 'active' AND email != '' ORDER BY id LIMIT 1");
            $to = (string) ($admin['email'] ?? '');
        }
        if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $appName = $config['app_name'] ?? 'App';
        $body = "มีข้อความติดต่อใหม่บน {$appName}\n\n"
            . "ชื่อ: {$name}\n"
            . "อีเมล: " . ($email !== '' ? $email : '-') . "\n"
            . "เบอร์: " . ($phone !== '' ? $phone : '-') . "\n"
            . "หัวข้อ: " . ($subject !== '' ? $subject : '-') . "\n\n"
            . "ข้อความ:\n{$message}\n";

        Mailer::send($to, "[{$appName}] ข้อความติดต่อใหม่จาก {$name}", $body);
    }
}
