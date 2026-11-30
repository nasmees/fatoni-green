<?php
/**
 * Unit tests — รันด้วย: php tests/run.php
 * ไม่ต้องใช้ PHPUnit/Composer
 */

error_reporting(E_ALL);

// จำลอง web SAPI — CLI จะเห็น SCRIPT_NAME เป็น path ของ test file
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// Autoloader (เหมือน bootstrap.php แต่ไม่ start session/DB)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $parts = explode('\\', substr($class, $len));
    $file = $baseDir . strtolower($parts[0]) . '/' . $parts[1] . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

require_once dirname(__DIR__) . '/app/core/helpers.php';

// ---------- test helpers ----------
$passed = 0;
$failed = 0;

function ok(bool $cond, string $name): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "  PASS  {$name}\n";
    } else {
        $failed++;
        echo "  FAIL  {$name}\n";
    }
}

function section(string $name): void
{
    echo "\n== {$name} ==\n";
}

// ---------- helpers.php ----------
section('helpers');

ok(e('<b>"x"</b>') === '&lt;b&gt;&quot;x&quot;&lt;/b&gt;', 'e() escapes HTML');
ok(e(null) === '', 'e() handles null');
ok(url('/login') === '/login', 'url() root path');
ok(url('login') === '/login', 'url() adds leading slash');
ok(url('https://example.com') === 'https://example.com', 'url() passes absolute URL');
ok(strpos(csrf_field(), 'name="_csrf"') !== false, 'csrf_field() renders hidden input');
ok(csrf_token() === csrf_token(), 'csrf_token() stable within session');
ok(format_date('2026-01-02 03:04:05') === '02/01/2026 03:04', 'format_date()');
ok(format_date('') === '', 'format_date() empty');

// ---------- Database ----------
section('Database (sqlite temp)');

$dbFile = tempnam(sys_get_temp_dir(), 'mvc_test_') . '.sqlite';
$db = new \App\Core\Database(['db_path' => $dbFile]);
$db->query('CREATE TABLE items (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, qty INTEGER)');

$id1 = $db->insert('items', ['name' => 'apple', 'qty' => 3]);
$id2 = $db->insert('items', ['name' => 'banana', 'qty' => 5]);
ok($id1 > 0 && $id2 > 0, 'insert() returns ids');

$row = $db->fetchOne('SELECT * FROM items WHERE id = ?', [$id1]);
ok($row['name'] === 'apple' && (int) $row['qty'] === 3, 'fetchOne()');

$db->update('items', ['qty' => 10], 'id = ?', [$id1]);
ok((int) $db->fetchOne('SELECT qty FROM items WHERE id = ?', [$id1])['qty'] === 10, 'update()');

$page = $db->paginate('SELECT * FROM items ORDER BY id', [], 1, 2);
ok($page['total'] === 2 && $page['last_page'] === 2 && count($page['items']) === 1, 'paginate() page 2');

$db->delete('items', 'id = ?', [$id2]);
ok($db->fetchOne('SELECT id FROM items WHERE id = ?', [$id2]) === null, 'delete()');

@unlink($dbFile);

// ---------- Model ----------
section('Model (fillable)');

// ใช้ Post model กับ temp DB ผ่าน DatabaseManager ไม่ได้ — ทดสอบ filter logic ผ่าน anonymous class
$model = new class extends \App\Core\Model {
    protected string $table = 'items';
    protected array $fillable = ['name', 'qty'];
};
// inject db เอง
$ref = new ReflectionProperty(\App\Core\Model::class, 'db');
$ref->setAccessible(true);
$dbFile2 = tempnam(sys_get_temp_dir(), 'mvc_test_') . '.sqlite';
$db2 = new \App\Core\Database(['db_path' => $dbFile2]);
$db2->query('CREATE TABLE items (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, qty INTEGER, secret TEXT)');
$ref->setValue($model, $db2);

$model->create(['name' => 'x', 'qty' => 1, 'secret' => 'should-be-filtered']);
$row = $db2->fetchOne('SELECT * FROM items LIMIT 1');
ok($row['name'] === 'x' && !isset($row['secret']) || $row['secret'] === null, 'create() respects fillable');

@unlink($dbFile2);

// ---------- PostController::slugify ----------
section('PostController::slugify');

$ctrl = new \App\Controllers\PostController();
$m = new ReflectionMethod(\App\Controllers\PostController::class, 'slugify');
$m->setAccessible(true);
ok($m->invoke($ctrl, 'Hello World!') === 'hello-world', 'slugify latin');
ok($m->invoke($ctrl, '  ทดสอบ   บทความ  ') !== '', 'slugify thai produces slug');
ok($m->invoke($ctrl, '---') === '', 'slugify empty');

// ---------- Mailer::encodeHeader ----------
section('Mailer');

$m2 = new ReflectionMethod(\App\Core\Mailer::class, 'encodeHeader');
$m2->setAccessible(true);
ok($m2->invoke(null, 'Plain Name') === 'Plain Name', 'encodeHeader ascii');
$enc = $m2->invoke(null, 'ชื่อไทย');
ok(strpos($enc, '=?UTF-8?B?') === 0, 'encodeHeader thai base64');

// ---------- Result ----------
echo "\n========================================\n";
echo "Results: {$passed} passed, {$failed} failed\n";
exit($failed > 0 ? 1 : 0);
