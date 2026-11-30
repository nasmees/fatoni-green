<?php
// Autoloader (PSR-4 like for App\)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $parts = explode('\\', $relativeClass);
    // App\Core\Router -> app/core/Router.php
    // App\Controllers\UserController -> app/controllers/UserController.php
    // App\Models\User -> app/models/User.php
    $file = $baseDir . strtolower($parts[0]) . '/' . $parts[1] . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Helpers
$helpersFile = __DIR__ . '/helpers.php';
if (file_exists($helpersFile)) {
    require_once $helpersFile;
}

// Session cookie params
if (PHP_VERSION_ID < 70300) {
    session_set_cookie_params(86400, '/', '', false, true);
} else {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => '',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

$configFile = __DIR__ . '/../config/config.php';
$config = require $configFile;
session_name(isset($config['session_name']) ? $config['session_name'] : 'app_session');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set(isset($config['timezone']) ? $config['timezone'] : 'Asia/Bangkok');

// Auto-create SQLite DB + seed admin ถ้ายังไม่มีข้อมูล
$dbConfigFile = __DIR__ . '/../config/database.php';
$dbConfig = require $dbConfigFile;
$dbPath = isset($dbConfig['db_path']) ? $dbConfig['db_path'] : (dirname(__DIR__, 2) . '/database/app.sqlite');

if (!file_exists($dbPath)) {
    $dbDir = dirname($dbPath);
    if (!is_dir($dbDir)) {
        @mkdir($dbDir, 0777, true);
    }

    try {
        if (!extension_loaded('pdo_sqlite')) {
            throw new \RuntimeException('PDO SQLite extension is not loaded. Please enable pdo_sqlite.');
        }
        $pdo = new \PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        $pdo->setAttribute(\PDO::ATTR_TIMEOUT, 5);
        $pdo->exec('PRAGMA foreign_keys = ON');
        try {
            $pdo->exec('PRAGMA journal_mode = WAL');
        } catch (\Throwable $e) {
            // ignore
        }

        $schemaPath = dirname(__DIR__, 2) . '/database/schema.sql';
        $schema = @file_get_contents($schemaPath);
        if ($schema !== false && $schema !== '') {
            $pdo->exec($schema);
        }

        // Seed admin account (admin / admin123) ถ้าตาราง users ว่าง
        $count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count === 0) {
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, name, email, role, status) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                'admin',
                password_hash('admin123', PASSWORD_DEFAULT),
                'Administrator',
                'admin@example.com',
                'admin',
                'active',
            ]);
        }
    } catch (\Throwable $e) {
        $logDir = dirname(__DIR__, 2) . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        @file_put_contents($logDir . '/install_error.log', '[' . date('Y-m-d H:i:s') . '] ' . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n", FILE_APPEND);
    }
}

// Ensure newer tables exist on existing DBs (lightweight migration)
try {
    if (extension_loaded('pdo_sqlite') && file_exists($dbPath)) {
        $pdo = new \PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT,
            phone TEXT,
            subject TEXT,
            message TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'new',
            ip TEXT,
            created_at TEXT DEFAULT (datetime('now', 'localtime')),
            updated_at TEXT DEFAULT (datetime('now', 'localtime'))
        )");
        $pdo->exec("CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT,
            content TEXT,
            status TEXT NOT NULL DEFAULT 'draft',
            created_by INTEGER,
            created_at TEXT DEFAULT (datetime('now', 'localtime')),
            updated_at TEXT DEFAULT (datetime('now', 'localtime')),
            FOREIGN KEY (created_by) REFERENCES users(id)
        )");
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_contacts_status ON contacts(status)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_posts_status ON posts(status)');
        $pdo->exec("CREATE TABLE IF NOT EXISTS password_resets (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL,
            token_hash TEXT NOT NULL,
            expires_at TEXT NOT NULL,
            used_at TEXT,
            created_at TEXT DEFAULT (datetime('now', 'localtime'))
        )");
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_password_resets_email ON password_resets(email)');

        // เพิ่ม column avatar ใน users ถ้ายังไม่มี (SQLite ไม่มี ADD COLUMN IF NOT EXISTS)
        $cols = $pdo->query('PRAGMA table_info(users)')->fetchAll(\PDO::FETCH_COLUMN, 1);
        if (!in_array('avatar', $cols, true)) {
            $pdo->exec('ALTER TABLE users ADD COLUMN avatar TEXT');
        }
    }
} catch (\Throwable $e) {
    // ignore — schema.sql ยังเป็น source of truth สำหรับ DB ใหม่
}
