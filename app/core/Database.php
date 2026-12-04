<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Lớp Database - Quản lý kết nối Cơ sở dữ liệu duy nhất (Singleton PDO Pattern)
 */
class Database {
    private static ?PDO $instance = null;

    /**
     * Khóa hàm khởi tạo để đảm bảo tính chất Singleton
     */
    private function __construct() {}
    private function __clone() {}

    /**
     * Lấy thể hiện kết nối PDO duy nhất
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $config = config('database');

            $host    = $config['host'] ?? '127.0.0.1';
            $port    = $config['port'] ?? 3306;
            $dbname  = $config['dbname'] ?? 'lumiere_spa';
            $user    = $config['username'] ?? 'root';
            $pass    = $config['password'] ?? '';
            $charset = $config['charset'] ?? 'utf8mb4';

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE {$charset}_unicode_ci"
            ];

            $sslEnabled = !empty($config['ssl']) || !empty($config['ssl_ca']);
            if ($sslEnabled) {
                $sslCa = trim((string) ($config['ssl_ca'] ?? ''));
                if ($sslCa === '' && file_exists('/etc/ssl/certs/ca-certificates.crt')) {
                    $sslCa = '/etc/ssl/certs/ca-certificates.crt';
                }
                if ($sslCa !== '' && defined('PDO::MYSQL_ATTR_SSL_CA')) {
                    $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
                }
                if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = !empty($config['ssl_verify']);
                }
            }

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // Ghi log lỗi bảo mật (không đưa thông tin nhạy cảm ra ngoài)
                error_log("[Database Connection Error] " . $e->getMessage());

                // Nếu đang ở chế độ debug thì ném lỗi, nếu không thì hiển thị trang lỗi thân thiện
                if (config('app.debug', false)) {
                    throw new PDOException("Lỗi kết nối CSDL: " . $e->getMessage(), (int)$e->getCode());
                } else {
                    View::renderError('db_error', [
                        'message' => 'Hệ thống đang bảo trì kết nối cơ sở dữ liệu. Vui lòng quay lại sau ít phút.'
                    ], 500);
                    exit;
                }
            }
        }

        return self::$instance;
    }

    /**
     * Alias để lấy thể hiện kết nối PDO
     */
    public static function getConnection(): PDO {
        return self::getInstance();
    }

    /**
     * Phương thức kiểm tra trạng thái kết nối CSDL an toàn (dùng cho debug/healthcheck)
     */
    public static function testConnection(): array {
        try {
            $pdo = self::getInstance();
            $version = $pdo->query("SELECT VERSION()")->fetchColumn();
            $dbName = $pdo->query("SELECT DATABASE()")->fetchColumn();
            
            // Đếm số lượng bảng
            $tableCount = $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()")->fetchColumn();

            return [
                'status' => 'connected',
                'database' => $dbName,
                'version' => $version,
                'tables_count' => (int) $tableCount
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => config('app.debug') ? $e->getMessage() : 'Không thể kết nối đến cơ sở dữ liệu.'
            ];
        }
    }
}
