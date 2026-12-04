<?php
namespace App\Core;

/**
 * Lớp App - Trái tim khởi động và điều phối toàn bộ vòng đời ứng dụng MVC
 */
class App {
    protected Router $router;
    protected string $baseDir;

    public function __construct(string $baseDir) {
        $this->baseDir = $baseDir;
        $this->router = new Router();
    }

    /**
     * Khởi chạy ứng dụng
     */
    public function run(): void {
        // 1. Nạp file cấu hình môi trường .env
        $this->loadEnvironment();

        // 2. Thiết lập trình xử lý lỗi và ngoại lệ tập trung
        $this->setupErrorHandling();

        // 3. Khởi tạo Session an toàn
        session_start_safe();

        // 4. Nạp các tuyến đường từ routes/web.php
        $router = $this->router;
        $routesPath = $this->baseDir . '/routes/web.php';
        if (file_exists($routesPath)) {
            require $routesPath;
        }

        // 5. Phân phối và xử lý Request
        $this->router->dispatch();
    }

    /**
     * Tự động đọc và nạp các biến từ file .env (không cần thư viện ngoài)
     */
    protected function loadEnvironment(): void {
        $envFile = $this->baseDir . '/.env';
        if (!file_exists($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            // Bỏ qua dòng comment
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);

                // Loại bỏ nháy kép hoặc nháy đơn bao ngoài
                if (strlen($value) > 1 && (($value[0] === '"' && $value[-1] === '"') || ($value[0] === "'" && $value[-1] === "'"))) {
                    $value = substr($value, 1, -1);
                }

                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
                putenv("{$key}={$value}");
            }
        }
    }

    /**
     * Cấu hình Error và Exception Handler tập trung
     */
    protected function setupErrorHandling(): void {
        $debug = config('app.debug', true);

        if ($debug) {
            error_reporting(E_ALL);
            ini_set('display_errors', '1');
        } else {
            error_reporting(0);
            ini_set('display_errors', '0');
        }

        // Bắt lỗi PHP Warnings, Notices chuyển thành ErrorException
        set_error_handler(function ($severity, $message, $file, $line) {
            if (!(error_reporting() & $severity)) {
                return false;
            }
            throw new \ErrorException($message, 0, $severity, $file, $line);
        });

        // Bắt ngoại lệ chưa được xử lý
        set_exception_handler(function (\Throwable $e) use ($debug) {
            $this->logException($e);

            if ($debug) {
                View::renderError('500', [
                    'title' => 'Lỗi Ngoại Lệ Hệ Thống (Debug Mode)',
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                    'debug' => true
                ], 500);
            } else {
                View::renderError('500', [
                    'title' => 'Sự Cố Hệ Thống',
                    'message' => 'Hệ thống đang gặp sự cố tạm thời. Đội ngũ kỹ thuật đã được thông báo để khắc phục.',
                    'debug' => false
                ], 500);
            }
        });
    }

    /**
     * Ghi vết ngoại lệ vào storage/logs/app.log an toàn
     */
    protected function logException(\Throwable $e): void {
        $logDir = $this->baseDir . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/app.log';
        $time = date('Y-m-d H:i:s');
        $msg = "[{$time}] " . get_class($e) . ": {$e->getMessage()} in {$e->getFile()}:{$e->getLine()}\n";
        
        file_put_contents($logFile, $msg, FILE_APPEND | LOCK_EX);
    }
}
