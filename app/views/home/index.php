<?php
/**
 * หน้าแรกฝั่ง public — เนื้อหา generic แก้ไขได้ตามโปรเจกต์
 * ตัวแปรจาก controller: $page_title (และ $this->config['app_name'])
 */
$appName = $this->config['app_name'] ?? 'App';
?>

<!-- Hero -->
<section class="bg-gradient-to-br from-primary-50 via-white to-primary-100 pt-32 pb-20 px-4">
    <div class="max-w-6xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 bg-white border border-primary-200 text-primary-800 text-xs font-medium px-3 py-1.5 rounded-full mb-6 shadow-sm">
            <span class="w-2 h-2 bg-primary-600 rounded-full animate-pulse"></span>
            ยินดีต้อนรับสู่ <?= e($appName) ?>
        </div>
        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 leading-tight mb-5">
            แก้ไขหัวข้อหลัก<br class="hidden md:block">
            <span class="text-primary-700">ของเว็บไซต์คุณที่นี่</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto mb-10">
            อธิบายจุดเด่นของบริการหรือสินค้า 1-2 ประโยค ตรงนี้ —
            ให้ลูกค้าเห็นคุณค่าภายใน 5 วินาทีแรก
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#contact"
               class="w-full sm:w-auto bg-primary-700 hover:bg-primary-800 text-white font-bold px-8 py-3.5 rounded-xl transition flex items-center justify-center gap-2">
                เริ่มต้นใช้งาน
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <a href="#features"
               class="w-full sm:w-auto border-2 border-primary-700 text-primary-700 font-semibold px-8 py-3.5 rounded-xl hover:bg-primary-50 transition">
                ดูฟีเจอร์
            </a>
        </div>
    </div>
</section>

<!-- Features -->
<section id="features" class="max-w-6xl mx-auto px-4 py-20">
    <h2 class="text-3xl font-bold text-center mb-3">ทำไมต้องเลือกเรา</h2>
    <p class="text-gray-500 text-center mb-12 max-w-xl mx-auto">แก้ไขหัวข้อย่อยและเนื้อหาแต่ละการ์ดให้ตรงกับธุรกิจของคุณ</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg hover:border-primary-200 transition">
            <div class="w-11 h-11 bg-primary-50 rounded-lg flex items-center justify-center mb-4">
                <i data-lucide="zap" class="w-5 h-5 text-primary-700"></i>
            </div>
            <h3 class="font-bold mb-1.5">รวดเร็ว</h3>
            <p class="text-sm text-gray-500 leading-relaxed">อธิบายจุดเด่นข้อที่ 1 — เช่น ความเร็ว, ความง่าย หรือประสิทธิภาพที่เหนือกว่า</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg hover:border-primary-200 transition">
            <div class="w-11 h-11 bg-primary-50 rounded-lg flex items-center justify-center mb-4">
                <i data-lucide="shield-check" class="w-5 h-5 text-primary-700"></i>
            </div>
            <h3 class="font-bold mb-1.5">ปลอดภัย</h3>
            <p class="text-sm text-gray-500 leading-relaxed">อธิบายจุดเด่นข้อที่ 2 — เช่น ระบบรักษาความปลอดภัย, การสำรองข้อมูล หรือมาตรฐาน</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg hover:border-primary-200 transition">
            <div class="w-11 h-11 bg-primary-50 rounded-lg flex items-center justify-center mb-4">
                <i data-lucide="headphones" class="w-5 h-5 text-primary-700"></i>
            </div>
            <h3 class="font-bold mb-1.5">ดูแลตลอด</h3>
            <p class="text-sm text-gray-500 leading-relaxed">อธิบายจุดเด่นข้อที่ 3 — เช่น บริการหลังการขาย, support หรือการรับประกัน</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-primary-700 py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-white mb-3">พร้อมเริ่มต้นแล้วหรือยัง?</h2>
        <p class="text-primary-100 mb-8">สมัครใช้งานหรือติดต่อเราได้เลย — ไม่เสียค่าใช้จ่ายในการเริ่มต้น</p>
        <a href="#contact"
           class="inline-flex items-center gap-2 bg-white text-primary-800 font-bold px-8 py-3.5 rounded-xl hover:bg-primary-50 transition">
            ติดต่อเรา
            <i data-lucide="arrow-right" class="w-5 h-5"></i>
        </a>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="max-w-4xl mx-auto px-4 py-20">
    <h2 class="text-3xl font-bold text-center mb-3">ติดต่อเรา</h2>
    <p class="text-gray-500 text-center mb-12">มีคำถามหรือต้องการข้อมูลเพิ่มเติม? ทิ้งข้อความไว้ได้เลย</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-5">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-primary-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="map-pin" class="w-5 h-5 text-primary-700"></i>
                </div>
                <div>
                    <h3 class="font-semibold">ที่อยู่</h3>
                    <p class="text-sm text-gray-500">แก้ไขที่อยู่บริษัท/ร้านค้าของคุณที่นี่</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-primary-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="phone" class="w-5 h-5 text-primary-700"></i>
                </div>
                <div>
                    <h3 class="font-semibold">โทรศัพท์</h3>
                    <p class="text-sm text-gray-500">0x-xxx-xxxx</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-primary-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="mail" class="w-5 h-5 text-primary-700"></i>
                </div>
                <div>
                    <h3 class="font-semibold">อีเมล</h3>
                    <p class="text-sm text-gray-500">contact@example.com</p>
                </div>
            </div>
        </div>

        <form method="POST" action="<?= e(url('/contact')) ?>" class="bg-gray-50 border border-gray-200 rounded-xl p-6 space-y-4">
            <?= csrf_field() ?>
            <!-- honeypot: ซ่อนจากคน ใช้ดักบอท -->
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อ <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="<?= e($_POST['name'] ?? '') ?>" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="ชื่อของคุณ">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">อีเมล</label>
                    <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="you@example.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">เบอร์โทร</label>
                    <input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="08x-xxx-xxxx">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">หัวข้อ</label>
                    <input type="text" name="subject" value="<?= e($_POST['subject'] ?? '') ?>" class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="เช่น สอบถามบริการ">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ข้อความ <span class="text-red-500">*</span></label>
                <textarea name="message" rows="4" required class="w-full rounded-lg border-gray-300 border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="พิมพ์ข้อความของคุณ..."><?= e($_POST['message'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="w-full bg-primary-700 hover:bg-primary-800 text-white font-semibold py-2.5 rounded-lg transition flex items-center justify-center gap-2">
                <i data-lucide="send" class="w-4 h-4"></i> ส่งข้อความ
            </button>
        </form>
    </div>
</section>
