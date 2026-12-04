<?php
/**
 * ==============================================================================
 * LUMIÈRE SPA - FRONT CONTROLLER
 * Điểm đón nhận duy nhất cho toàn bộ các yêu cầu HTTP gửi đến ứng dụng
 * ==============================================================================
 */

// Định nghĩa đường dẫn gốc dự án nếu chưa định nghĩa
if (!defined('BASE_DIR')) {
    define('BASE_DIR', dirname(__DIR__));
}

// Đăng ký Autoloader chuẩn PSR-4 cho namespace App\ (hỗ trợ cả Linux phân biệt hoa/thường)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_DIR . '/app/';

    $len = strlen($prefix);
    if (strncasecmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $relativePath = str_replace('\\', '/', $relativeClass) . '.php';
    $file = $baseDir . $relativePath;

    if (file_exists($file)) {
        require_once $file;
        return;
    }

    // Các thư mục gốc trong app/ dùng chữ thường trên đĩa (core, controllers, models, services, middlewares)
    $parts = explode('/', $relativePath);
    if (count($parts) > 1) {
        $parts[0] = strtolower($parts[0]);
        $mappedFile = $baseDir . implode('/', $parts);
        if (file_exists($mappedFile)) {
            require_once $mappedFile;
            return;
        }
    }

    // Fallback dò theo từng phân đoạn không phân biệt hoa/thường trên môi trường Linux
    $currentPath = rtrim($baseDir, '/');
    foreach (explode('/', $relativePath) as $segment) {
        if (!is_dir($currentPath)) {
            return;
        }
        $exact = $currentPath . '/' . $segment;
        if (file_exists($exact)) {
            $currentPath = $exact;
            continue;
        }
        $matched = null;
        $entries = @scandir($currentPath);
        if (is_array($entries)) {
            foreach ($entries as $entry) {
                if ($entry !== '.' && $entry !== '..' && strcasecmp($entry, $segment) === 0) {
                    $matched = $currentPath . '/' . $entry;
                    break;
                }
            }
        }
        if ($matched === null) {
            return;
        }
        $currentPath = $matched;
    }

    if (is_file($currentPath)) {
        require_once $currentPath;
    }
});

// Nạp các hàm Helper dùng chung toàn hệ thống
require_once BASE_DIR . '/app/helpers/url_helper.php';
require_once BASE_DIR . '/app/helpers/security_helper.php';
require_once BASE_DIR . '/app/helpers/session_helper.php';
require_once BASE_DIR . '/app/helpers/view_helper.php';
require_once BASE_DIR . '/app/helpers/auth_helper.php';

// Khởi chạy Ứng dụng MVC
$app = new App\Core\App(BASE_DIR);
$app->run();
