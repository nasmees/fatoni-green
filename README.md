# Fatoni Green — PHP MVC Starter

Starter kit สำหรับสร้างเว็บ + ระบบหลังบ้าน (admin panel) ด้วย PHP + SQLite + Tailwind UI — ไม่มี framework หนักๆ พร้อม auth, RBAC, CSRF, โมดูลตัวอย่างครบชุด เอาไปต่อยอดเป็นระบบอะไรก็ได้

## ความต้องการ

- PHP 7.4+ (ทดสอบกับ 8.x) พร้อม `pdo_sqlite`, `mbstring`
- Apache (mod_rewrite) หรือ `php -S localhost:8000`

## ติดตั้ง

```bash
# วางโฟลเดอร์ใน web root (เช่น /var/www/html/myapp) หรือรัน built-in server
php -S localhost:8000 -t .
```

เปิด `http://localhost:8000` — เห็นหน้าเว็บหน้าบ้านก่อน แล้วกด "เข้าสู่ระบบ" เพื่อเข้า admin
ระบบจะสร้าง `database/app.sqlite` + schema + admin ให้อัตโนมัติครั้งแรก

**Login เริ่มต้น:** `admin` / `admin123` — **เปลี่ยนรหัสผ่านทันทีหลัง deploy**

## สิ่งที่มีให้

### หน้าบ้าน (public — ไม่ต้อง login)
- หน้าแรกสำเร็จรูป (hero, features, CTA, contact section) — แก้เนื้อหาใน `app/views/home/index.php`
- ฟอร์มติดต่อจริง — บันทึกลงตาราง `contacts` + แจ้งเตือนแอดมินทางอีเมล (CSRF + honeypot กันบอท)
- Layout `public.php` (navbar + footer) แยกจาก admin — เพิ่มหน้า public ได้ด้วย `$this->view('...', $data, 'public')`

### หลังบ้าน (admin — ต้อง login)
- **Session auth** — login/logout, `password_hash`, `session_regenerate_id`, suspend check
- **Rate limit login** — ผิด 5 ครั้งใน 10 นาที ล็อก 10 นาที
- **Password reset** — `/forgot-password` ส่ง token ทางอีเมล (hash ใน DB, หมดอายุ 1 ชม., ใช้ครั้งเดียว)
- **RBAC** — `role` = `admin`/`user`, `requireAdmin()` / `requireRole()` ใน controller
- **โมดูล users** — search/filter/pagination/CRUD + **export CSV** (ตาม filter ปัจจุบัน)
- **โมดูล posts** — ตัวอย่าง content CRUD (slug auto-gen, draft/published)
- **Contact inbox** (`/contacts`) — ดูข้อความจากฟอร์มหน้าบ้าน, เปลี่ยนสถานะ ใหม่/อ่านแล้ว/ตอบแล้ว
- **Activity log** (`/logs`, admin) — ดู audit log ทั้งหมด filter ตาม action
- **โปรไฟล์** (`/profile`) — แก้ข้อมูลตัวเอง, เปลี่ยนรหัสผ่าน, **อัปโหลด avatar** (≤2MB, JPG/PNG/GIF/WebP)
- **CSRF** — `csrf_field()` ทุก form + `verifyCsrfOrAbort()` ทุก POST
- **Flash messages** — success/error แสดงในทุก layout
- **Audit log** — `AdminLog::log()` บันทึก login, CRUD, export, password change

### ระบบหลังบ้าน
- **SQLite** — auto-create schema + seed admin ครั้งแรก, migration เบาๆ ใน bootstrap สำหรับตารางใหม่
- **Pagination** — `$db->paginate($sql, $params, $perPage, $page)`
- **Subfolder install** — `url()` / `app_base_path()` รองรับ `/subfolder/`
- **Mailer** — `App\Core\Mailer::send()` ใช้ `mail()`; ถ้าส่งไม่ได้เขียนลง `logs/mail.log` (dev)
- **Unit tests** — `php tests/run.php` (ไม่ต้องใช้ PHPUnit)

## การตั้งค่าอีเมล

แก้ `app/config/config.php`:

```php
'mail_to' => 'you@example.com',        // รับแจ้งเตือน contact form (ว่าง = ใช้อีเมล admin คนแรก)
'mail_from' => 'noreply@yourdomain.com',
'mail_from_name' => 'Fatoni Green',
```

> บน Windows/shared hosting `mail()` ต้องตั้งค่า SMTP ใน `php.ini` (`sendmail_path`) — ถ้าส่งไม่ได้ระบบจะ fallback เขียนลง `logs/mail.log` แทน

## โครงสร้าง

```
├── index.php                  # Front controller + routes
├── .htaccess                  # Security headers + rewrite + block app/ database/
├── uploads/avatars/           # ไฟล์อัปโหลด (มี .htaccess ปิด script execution)
├── tests/run.php              # Unit tests (php tests/run.php)
├── app/
│   ├── config/                # config.php, database.php
│   ├── core/
│   │   ├── bootstrap.php      # Autoloader, session, auto-create DB + migrations
│   │   ├── Router.php         # Router พร้อม {param} + base path (subfolder)
│   │   ├── Controller.php     # view/redirect/json/flash/CSRF/requireAuth/requireRole
│   │   ├── View.php           # View + layout renderer
│   │   ├── Database.php       # PDO wrapper + paginate()
│   │   ├── DatabaseManager.php# Shared PDO singleton
│   │   ├── Model.php          # Base model (fillable/create/update/delete)
│   │   ├── Mailer.php         # ส่งอีเมล + fallback logs/mail.log
│   │   └── helpers.php        # url(), asset(), e(), csrf_field(), format_date()
│   ├── controllers/           # Home, Auth, PasswordReset, Dashboard, User,
│   │                          # Contact, Post, Log, Profile
│   ├── models/                # User, AdminLog, Contact, Post
│   └── views/
│       ├── layouts/           # public.php (เว็บ), app.php (admin sidebar), guest.php (auth)
│       ├── home/ auth/ dashboard/ users/ contacts/ posts/ logs/ profile/
└── database/schema.sql
```

## เพิ่มหน้า/โมดูลใหม่

1. สร้าง controller ใน `app/controllers/` (extends `App\Core\Controller`)
2. สร้าง model ใน `app/models/` (extends `App\Core\Model`, set `$table` + `$fillable`)
3. สร้าง view ใน `app/views/<module>/` แล้ว render ด้วย `$this->view('module/page', $data, 'app')` (หรือ `'public'` สำหรับหน้าบ้าน)
4. ลง route ใน `index.php` แบบ closure:

```php
$router->get('/things', function () {
    (new \App\Controllers\ThingController())->index();
});
$router->post('/things', function () {
    (new \App\Controllers\ThingController())->store();
});
```

5. เพิ่มตารางใน `database/schema.sql` — DB เก่าจะได้ตารางใหม่อัตโนมัติผ่าน ensure-block ใน `app/core/bootstrap.php` (เพิ่ม `CREATE TABLE IF NOT EXISTS` / `ALTER TABLE` check ตรงนั้น)

## รันเทสต์

```bash
php tests/run.php
```

## เปลี่ยน theme สี

แก้ `tailwind.config` ใน `app/views/layouts/*.php` — ชุด `primary` ตอนนี้คือเขียว `#0B5D3B`
