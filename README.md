# PHP MVC Starter

Starter kit สำหรับสร้างระบบ PHP + SQLite + Tailwind UI ในสไตล์เดียวกับระบบรับสมัคร (sidebar layout, stat cards, filter bar, ตาราง + pagination, flash messages, CSRF)

## ความต้องการ

- PHP 7.4+ (ทดสอบกับ 8.x) พร้อม `pdo_sqlite`
- Apache (mod_rewrite) หรือ `php -S localhost:8000`

## ติดตั้ง

```bash
# วางโฟลเดอร์ใน web root (เช่น /var/www/html/myapp) หรือรัน built-in server
php -S localhost:8000 -t .
```

เปิด `http://localhost:8000` — ระบบจะสร้าง `database/app.sqlite` + schema + admin ให้อัตโนมัติครั้งแรก

**Login เริ่มต้น:** `admin` / `admin123` — **เปลี่ยนรหัสผ่านทันทีหลัง deploy**

## โครงสร้าง

```
├── index.php                  # Front controller + routes
├── .htaccess                  # Security headers + rewrite + block app/ database/
├── app/
│   ├── config/                # config.php, database.php
│   ├── core/
│   │   ├── bootstrap.php      # Autoloader, session, auto-create DB + seed admin
│   │   ├── Router.php         # Router พร้อม {param} + base path (subfolder)
│   │   ├── Controller.php     # view/redirect/json/flash/CSRF/requireAuth/requireRole
│   │   ├── View.php           # View + layout renderer
│   │   ├── Database.php       # PDO wrapper + paginate()
│   │   ├── DatabaseManager.php# Shared PDO singleton
│   │   ├── Model.php          # Base model (fillable/create/update/delete)
│   │   └── helpers.php        # url(), asset(), e(), csrf_field(), format_date()
│   ├── controllers/           # AuthController, DashboardController, UserController
│   ├── models/                # User, AdminLog
│   └── views/
│       ├── layouts/           # guest.php (login), app.php (sidebar+drawer)
│       ├── auth/login.php
│       ├── dashboard/index.php
│       └── users/             # index (search/filter/paginate), form (create/edit)
└── database/schema.sql
```

## Features ที่มีให้

- **Session auth** — login/logout, `password_hash`, `session_regenerate_id`, suspend check
- **RBAC พื้นฐาน** — `role` = `admin`/`user`, `requireAdmin()` / `requireRole()` ใน controller
- **CSRF** — `csrf_field()` ในทุก form + `verifyCsrfOrAbort()` ใน POST handler
- **Flash messages** — `$this->flash('success'|'error', ...)` แสดงใน layout
- **Audit log** — `AdminLog::log()` บันทึก login/user CRUD (table `admin_logs`)
- **Pagination** — `$db->paginate($sql, $params, $perPage, $page)`
- **Subfolder install** — `url()` / `app_base_path()` รองรับ `/subfolder/` อัตโนมัติ
- **UI kit** — Tailwind theme (primary green), Noto Sans Thai, lucide icons, stat cards, filter bar, table, badges, mobile drawer

## เพิ่มหน้า/โมดูลใหม่

1. สร้าง controller ใน `app/controllers/` (extends `App\Core\Controller`)
2. สร้าง model ใน `app/models/` (extends `App\Core\Model`, set `$table` + `$fillable`)
3. สร้าง view ใน `app/views/<module>/` แล้ว render ด้วย `$this->view('module/page', $data, 'app')`
4. ลง route ใน `index.php` แบบ closure:

```php
$router->get('/things', function () {
    (new \App\Controllers\ThingController())->index();
});
$router->post('/things', function () {
    (new \App\Controllers\ThingController())->store();
});
```

5. (ถ้าต้องการ) เพิ่มตารางใน `database/schema.sql` — ลบ `database/app.sqlite` เพื่อ re-seed หรือเขียน migration ใน bootstrap

## เปลี่ยน theme สี

แก้ `tailwind.config` ใน `app/views/layouts/*.php` — ชุด `primary` ตอนนี้คือเขียว `#0B5D3B` (โทนเดียวกับระบบรับสมัคร)
