<?php
namespace App\Core;

/**
 * Mailer — ส่งอีเมลผ่าน mail() ของ PHP
 * ถ้าส่งไม่สำเร็จ (เช่น dev machine ไม่มี MTA) จะเขียนลง logs/mail.log
 * เพื่อให้ dev ยังหยิบลิงก์/เนื้อหาจาก log ได้
 */
class Mailer
{
    /**
     * @return bool true ถ้าส่งผ่าน mail() สำเร็จ, false ถ้าตกไป log
     */
    public static function send(string $to, string $subject, string $bodyText, ?string $bodyHtml = null): bool
    {
        $config = require dirname(__DIR__) . '/config/config.php';
        $from = $config['mail_from'] ?? 'noreply@example.com';
        $fromName = $config['mail_from_name'] ?? 'App';

        $headers = [];
        $headers[] = 'From: ' . self::encodeHeader($fromName) . ' <' . $from . '>';
        $headers[] = 'MIME-Version: 1.0';
        if ($bodyHtml !== null) {
            $boundary = 'b_' . bin2hex(random_bytes(8));
            $headers[] = 'Content-Type: multipart/alternative; boundary="' . $boundary . '"';
            $body = "--{$boundary}\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n{$bodyText}\r\n"
                . "--{$boundary}\r\nContent-Type: text/html; charset=UTF-8\r\n\r\n{$bodyHtml}\r\n"
                . "--{$boundary}--";
        } else {
            $headers[] = 'Content-Type: text/plain; charset=UTF-8';
            $body = $bodyText;
        }

        $ok = @mail($to, self::encodeHeader($subject), $body, implode("\r\n", $headers));
        if ($ok) {
            return true;
        }

        // fallback: เขียนลง log (dev)
        $logDir = dirname(__DIR__, 2) . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        @file_put_contents(
            $logDir . '/mail.log',
            '[' . date('Y-m-d H:i:s') . "] To: {$to} | Subject: {$subject}\n{$bodyText}\n---\n",
            FILE_APPEND
        );
        return false;
    }

    private static function encodeHeader(string $value): string
    {
        // ถ้ามีอักขระนอก ASCII (เช่น ภาษาไทย) ให้ encode แบบ RFC 2047
        if (preg_match('/[^\x20-\x7E]/', $value)) {
            return '=?UTF-8?B?' . base64_encode($value) . '?=';
        }
        return $value;
    }
}
