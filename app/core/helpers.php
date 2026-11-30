<?php
/**
 * Global helpers — base path detection, URL generation, escaping, CSRF
 */

if (!function_exists('app_base_path')) {
    /**
     * Detect application base path (subfolder install support)
     * Returns '' for root, or '/subfolder' for subfolder installs.
     */
    function app_base_path()
    {
        static $base = null;
        if ($base !== null) {
            return $base;
        }

        $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
        $dir = str_replace('\\', '/', dirname($script));

        if ($dir === '/' || $dir === '.' || $dir === '\\' || $dir === '') {
            $base = '';
        } else {
            $base = rtrim($dir, '/');
        }

        if ($base === '' && !empty($_SERVER['PHP_SELF'])) {
            $phpSelf = str_replace('\\', '/', $_SERVER['PHP_SELF']);
            $phpSelf = preg_replace('#/index\.php(/.*)?$#', '/index.php', $phpSelf);
            $dir2 = dirname($phpSelf);
            if ($dir2 !== '/' && $dir2 !== '.' && $dir2 !== '\\' && $dir2 !== '') {
                $base = rtrim($dir2, '/');
            }
        }

        return $base;
    }
}

if (!function_exists('url')) {
    /** url('/login') => /login  or  /subfolder/login */
    function url($path = '')
    {
        $base = app_base_path();
        $path = (string) $path;

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        if ($path === '' || $path === '/') {
            return $base === '' ? '/' : $base . '/';
        }
        if ($path[0] !== '/') {
            $path = '/' . $path;
        }
        return $base . $path;
    }
}

if (!function_exists('asset')) {
    function asset($path)
    {
        $p = str_replace('\\', '/', trim((string) $path));
        $p = preg_replace('#^/+public/+#i', '', $p);
        $p = ltrim($p, '/');
        return url('/' . $p);
    }
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('format_date')) {
    function format_date($date, $showTime = true)
    {
        if (empty($date)) {
            return '';
        }
        $ts = strtotime((string) $date);
        if ($ts === false) {
            return (string) $date;
        }
        return date($showTime ? 'd/m/Y H:i' : 'd/m/Y', $ts);
    }
}
