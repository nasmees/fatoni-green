-- ============================================================
-- Fatoni Green — Demo seed data
-- รันด้วย: php -r '$p=new PDO("sqlite:database/app.sqlite");$p->exec(file_get_contents("database/seed.sql"));'
-- หรือ import ผ่าน sqlite client
-- รหัสผ่าน user ตัวอย่างทั้งหมด: password123
-- ============================================================

-- Demo users (admin / admin123 ยังเป็น admin หลัก)
INSERT INTO users (username, password_hash, name, email, phone, role, status, last_login_at) VALUES
('somchai',  '$2y$10$2wqj2W7NOWjjoWSYeKZ8AuTjLp.pO1zk0YtBKOit3wW3hQFk91ACq', 'สมชาย ใจดี',     'somchai@example.com',  '081-234-5678', 'user',  'active', datetime('now','localtime','-2 hours')),
('suda',     '$2y$10$2wqj2W7NOWjjoWSYeKZ8AuTjLp.pO1zk0YtBKOit3wW3hQFk91ACq', 'สุดา รักงาน',    'suda@example.com',     '089-555-1234', 'user',  'active', datetime('now','localtime','-1 day')),
('pranee',   '$2y$10$2wqj2W7NOWjjoWSYeKZ8AuTjLp.pO1zk0YtBKOit3wW3hQFk91ACq', 'ปราณี มั่นคง',   'pranee@example.com',   '092-777-8899', 'admin', 'active', datetime('now','localtime','-3 days')),
('wichai',   '$2y$10$2wqj2W7NOWjjoWSYeKZ8AuTjLp.pO1zk0YtBKOit3wW3hQFk91ACq', 'วิชัย บุญมา',    'wichai@example.com',   '086-111-2222', 'user',  'suspended', NULL),
('malee',    '$2y$10$2wqj2W7NOWjjoWSYeKZ8AuTjLp.pO1zk0YtBKOit3wW3hQFk91ACq', 'มาลี สดใส',     'malee@example.com',    '095-333-4444', 'user',  'active', datetime('now','localtime','-5 hours'));

-- Demo posts
INSERT INTO posts (title, slug, content, status, created_by, created_at) VALUES
('ยินดีต้อนรับสู่ Fatoni Green', 'welcome-to-fatoni-green',
 'Fatoni Green เป็น PHP MVC starter ที่พร้อมใช้งานทันที — มีหน้าเว็บหน้าบ้านและระบบหลังบ้านครบชุด\n\nเริ่มจากอ่านเอกสารที่ /docs/ แล้วปรับแต่งให้เข้ากับโปรเจกต์ของคุณ',
 'published', 1, datetime('now','localtime','-25 days')),
('วิธีเพิ่มโมดูลใหม่ใน 5 ขั้นตอน', 'how-to-add-module',
 '1. สร้าง Model ใน app/models/\n2. สร้าง Controller ใน app/controllers/\n3. สร้าง View ใน app/views/\n4. เพิ่ม route ใน index.php\n5. เพิ่มตารางใน schema.sql + bootstrap ensure-block',
 'published', 1, datetime('now','localtime','-18 days')),
('คู่มือ deployment สำหรับ shared hosting', 'deployment-guide',
 'วางโฟลเดอร์ใน public_html แล้วเปิด URL ได้เลย — ระบบสร้าง database ให้อัตโนมัติ\n\nอย่าลืมเปลี่ยนรหัสผ่าน admin และตั้งค่า mail_to ใน config.php',
 'published', 3, datetime('now','localtime','-10 days')),
('แผนพัฒนา Q1: API + export', 'roadmap-q1',
 'Roadmap เบื้องต้น:\n- REST API สำหรับ mobile app\n- Export Excel แทน CSV\n- Dark mode\n- Unit test coverage เพิ่มเติม',
 'draft', 1, datetime('now','localtime','-2 days'));

-- Demo contacts (ข้อความจากฟอร์มหน้าบ้าน)
INSERT INTO contacts (name, email, phone, subject, message, status, ip, created_at) VALUES
('คุณนภา ใจดี',   'napha@example.com',   '081-111-0001', 'สอบถามบริการ',      'สนใจใช้ระบบสำหรับร้านค้าเล็กๆ รบกวนแจ้งราคาและฟีเจอร์ที่มีให้หน่อยครับ', 'new',     '110.164.1.10', datetime('now','localtime','-3 hours')),
('คุณอรุณี พูนสุข', 'arunee@example.com',  '089-222-0002', 'นัดหมายสาธิต',       'ขอเวลานัดหมายสาธิตระบบหน่อยค่ะ จะเป็นวันไหนก็สะดวก', 'new',     '171.96.34.22',  datetime('now','localtime','-1 day')),
('คุณประเสริฐ กิจ', 'prasert@example.com', '092-333-0003', 'ปัญหาการใช้งาน',      'login แล้วเด้งกลับหน้า login ตลอด เป็นอะไรผิดปกติไหมครับ', 'read',    '202.28.9.45',   datetime('now','localtime','-2 days')),
('คุณวิภา รุ่งเรือง', 'wipa@example.com',   '095-444-0004', NULL,                 'ขอบคุณสำหรับระบบครับ ใช้งานง่ายมาก อยากได้ฟีเจอร์ export PDF ด้วย', 'replied', '1.46.10.88',     datetime('now','localtime','-4 days')),
('คุณธนกร แสงจันทร์','thankorn@example.com','081-555-0005','เสนอความร่วมมือ',    'เรามีช่องทางจัดจำหน่ายอยู่ อยากคุยเรื่อง partnership ครับ', 'new',     '27.130.45.6',   datetime('now','localtime','-6 days')),
('คุณสุดา มงคล',    'suda.m@example.com',  '089-666-0006', 'สอบถามราคา',         'ต้องการใช้งานสำหรับ 50 user ราคาต่อเดือนเท่าไหร่ครับ', 'read',    '49.228.19.3',   datetime('now','localtime','-8 days'));
