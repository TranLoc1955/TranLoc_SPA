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

// Đăng ký Autoloader chuẩn PSR-4 thủ công cho namespace App\
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_DIR . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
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
