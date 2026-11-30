<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;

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

        $this->flash('success', 'ส่งข้อความเรียบร้อย ขอบคุณที่ติดต่อเรา');
        $this->redirect('/#contact');
    }
}
