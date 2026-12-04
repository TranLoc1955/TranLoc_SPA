<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

/**
 * HomeController - Xử lý các trang thông tin công khai và kiểm tra nền tảng
 */
class HomeController extends Controller
{
    /**
     * Điểm vào gốc (/) khi truy cập localhost:
     * - Chưa đăng nhập: chuyển hướng ngay tới trang Đăng nhập (/login).
     * - Đã đăng nhập: chuyển hướng theo vai trò (Customer -> /home, Staff -> /staff/dashboard, Admin -> /admin/dashboard).
     */
    public function entry(): void
    {
        if (!is_logged_in()) {
            $this->redirect('login');
            return;
        }

        switch (strtolower((string) current_user_role())) {
            case 'admin':
                $this->redirect('admin/dashboard');
                break;
            case 'staff':
                $this->redirect('staff/dashboard');
                break;
            case 'customer':
            default:
                $this->redirect('home');
                break;
        }
    }

    /**
     * Trang chủ website TranLoc SPA (/home)
     */
    public function index(): void
    {
        $this->render('customer/home', [
            'pageTitle' => config('app.name', 'TranLoc SPA') . ' — Nơi Thân - Tâm - Trí Tìm Về Miền Tĩnh Lặng',
            'currentNav' => 'home'
        ]);
    }

    /**
     * Trang giới thiệu thương hiệu và đội ngũ
     */
    public function about(): void
    {
        $this->render('customer/about', [
            'pageTitle' => 'Về Chúng Tôi — Câu Chuyện Thương Hiệu ' . config('app.name', 'TranLoc SPA'),
            'currentNav' => 'about'
        ]);
    }

    /**
     * Endpoint kiểm tra kết nối CSDL PDO nội bộ (chỉ hoạt động khi APP_DEBUG=true hoặc môi trường local)
     */
    public function dbTest(): void
    {
        $isLocal = env('APP_ENV', 'local') === 'local';
        $isDebug = (bool) env('APP_DEBUG', true);

        // Bảo mật: Không cho phép chạy trên production nếu tắt debug
        if (!$isLocal && !$isDebug) {
            $this->json([
                'status' => 'forbidden',
                'message' => 'Endpoint kiểm tra CSDL chỉ khả dụng trong môi trường phát triển (Local/Debug).'
            ], 403);
            return;
        }

        try {
            $pdo = Database::getInstance();

            // Truy vấn lấy tên CSDL và số lượng bảng hiện có
            $dbNameStmt = $pdo->query("SELECT DATABASE() AS db_name, VERSION() AS db_version");
            $dbInfo = $dbNameStmt->fetch();

            $tablesStmt = $pdo->query("SHOW TABLES");
            $tables = $tablesStmt->fetchAll(\PDO::FETCH_COLUMN);

            $this->json([
                'status' => 'success',
                'message' => 'Kết nối CSDL qua PDO Singleton thành công 100%!',
                'data' => [
                    'database_name' => $dbInfo['db_name'] ?? 'unknown',
                    'database_version' => $dbInfo['db_version'] ?? 'unknown',
                    'total_tables' => count($tables),
                    'tables' => $tables,
                    'timestamp' => date('Y-m-d H:i:s'),
                    'php_version' => PHP_VERSION,
                    'driver' => $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)
                ]
            ]);
        } catch (\PDOException $e) {
            $this->json([
                'status' => 'error',
                'message' => 'Kết nối CSDL thất bại: ' . $e->getMessage()
            ], 500);
        } catch (\Throwable $e) {
            $this->json([
                'status' => 'error',
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ], 500);
        }
    }
}
