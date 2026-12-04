<?php
namespace App\Core;

use PDO;
use PDOStatement;

/**
 * Lớp Model cơ sở - Cung cấp các thao tác truy vấn PDO chuẩn hóa và an toàn
 */
abstract class Model {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Chuẩn bị và thực thi một câu lệnh SQL với tham số an toàn (Prepared Statement)
     */
    protected function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Lấy toàn bộ danh sách bản ghi
     */
    protected function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Lấy duy nhất một bản ghi (hoặc null nếu không tìm thấy)
     */
    protected function fetch(string $sql, array $params = []): ?array {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Lấy giá trị của một cột duy nhất (ví dụ: COUNT(*), MAX())
     */
    protected function fetchColumn(string $sql, array $params = [], int $column = 0) {
        return $this->query($sql, $params)->fetchColumn($column);
    }

    /**
     * Thực thi lệnh INSERT / UPDATE / DELETE và trả về số dòng bị ảnh hưởng
     */
    protected function execute(string $sql, array $params = []): int {
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Lấy ID của bản ghi vừa chèn thành công
     */
    protected function lastInsertId(): string {
        return $this->db->lastInsertId();
    }

    /**
     * Bắt đầu một Transaction
     */
    public function beginTransaction(): bool {
        return $this->db->beginTransaction();
    }

    /**
     * Xác nhận Transaction
     */
    public function commit(): bool {
        return $this->db->commit();
    }

    /**
     * Hủy bỏ Transaction
     */
    public function rollBack(): bool {
        return $this->db->rollBack();
    }
}
