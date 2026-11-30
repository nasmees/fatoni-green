<?php
namespace App\Core;

/**
 * Shared PDO connection — models/controllers reuse the same instance
 * (ของเดิม new Database() ทุก model = connection ซ้ำหลายตัวต่อ request)
 */
class DatabaseManager
{
    private static $instance = null;

    public static function get(): Database
    {
        if (self::$instance === null) {
            $config = require dirname(__DIR__) . '/config/database.php';
            self::$instance = new Database($config);
        }
        return self::$instance;
    }
}
