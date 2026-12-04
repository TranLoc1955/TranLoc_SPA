<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model EmployeeService - Quản lý tương tác CSDL bảng `employee_services` (Phân công chuyên môn KTV)
 */
class EmployeeService extends Model
{
    protected string $table = 'employee_services';

    /**
     * Lấy danh sách dịch vụ chi tiết mà nhân viên đang đảm nhận
     */
    public function getServicesByEmployee(int $employeeId): array
    {
        $sql = "SELECT s.*, sc.name AS category_name, sc.slug AS category_slug, es.created_at AS assigned_at
                FROM {$this->table} es
                JOIN services s ON es.service_id = s.id
                JOIN service_categories sc ON s.category_id = sc.id
                WHERE es.employee_id = :employee_id
                ORDER BY sc.display_order ASC, s.name ASC";

        return $this->fetchAll($sql, ['employee_id' => $employeeId]);
    }

    /**
     * Lấy danh sách mảng ID các dịch vụ mà nhân viên đang đảm nhận
     * @return int[] Ví dụ: [1, 4, 5, 7]
     */
    public function getServiceIdsByEmployee(int $employeeId): array
    {
        $sql = "SELECT service_id FROM {$this->table} WHERE employee_id = :employee_id";
        $rows = $this->fetchAll($sql, ['employee_id' => $employeeId]);

        return array_map(fn($row) => (int) $row['service_id'], $rows);
    }

    /**
     * Lấy danh sách nhân viên có thể thực hiện một dịch vụ cụ thể
     */
    public function getEmployeesByService(int $serviceId, bool $activeOnly = true): array
    {
        $sql = "SELECT e.*, u.full_name, u.email, u.phone, u.avatar
                FROM {$this->table} es
                JOIN employees e ON es.employee_id = e.id
                JOIN users u ON e.user_id = u.id
                WHERE es.service_id = :service_id";
        $params = ['service_id' => $serviceId];

        if ($activeOnly) {
            $sql .= " AND e.status = 'active'";
        }

        $sql .= " ORDER BY e.rating DESC, u.full_name ASC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Kiểm tra nhân viên đã được phân công dịch vụ này chưa
     */
    public function isAssigned(int $employeeId, int $serviceId): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} 
                WHERE employee_id = :employee_id AND service_id = :service_id";
        $result = $this->fetch($sql, [
            'employee_id' => $employeeId,
            'service_id'  => $serviceId
        ]);

        return ((int) ($result['total'] ?? 0)) > 0;
    }

    /**
     * Phân công lại toàn bộ danh mục dịch vụ cho nhân viên (Transaction an toàn)
     */
    public function assignServices(int $employeeId, array $serviceIds): bool
    {
        $db = $this->db;
        $inTransaction = $db->inTransaction();

        if (!$inTransaction) {
            $db->beginTransaction();
        }

        try {
            // 1. Xóa toàn bộ phân công cũ
            $stmtDel = $db->prepare("DELETE FROM {$this->table} WHERE employee_id = :employee_id");
            $stmtDel->execute(['employee_id' => $employeeId]);

            // 2. Chèn các dịch vụ mới (lọc giá trị trùng lặp)
            $uniqueServiceIds = array_unique(array_filter(array_map('intval', $serviceIds)));

            if (!empty($uniqueServiceIds)) {
                $stmtIns = $db->prepare("INSERT INTO {$this->table} (employee_id, service_id, created_at) VALUES (:employee_id, :service_id, NOW())");
                foreach ($uniqueServiceIds as $srvId) {
                    if ($srvId > 0) {
                        $stmtIns->execute([
                            'employee_id' => $employeeId,
                            'service_id'  => $srvId
                        ]);
                    }
                }
            }

            if (!$inTransaction) {
                $db->commit();
            }

            return true;
        } catch (\Throwable $e) {
            if (!$inTransaction && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("[EmployeeService::assignServices] Lỗi: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Thêm một dịch vụ vào chuyên môn của nhân viên
     */
    public function addService(int $employeeId, int $serviceId): bool
    {
        if ($this->isAssigned($employeeId, $serviceId)) {
            return true;
        }

        $sql = "INSERT INTO {$this->table} (employee_id, service_id, created_at) 
                VALUES (:employee_id, :service_id, NOW())";
        return $this->execute($sql, [
            'employee_id' => $employeeId,
            'service_id'  => $serviceId
        ]);
    }

    /**
     * Gỡ một dịch vụ khỏi chuyên môn của nhân viên
     */
    public function removeService(int $employeeId, int $serviceId): bool
    {
        $sql = "DELETE FROM {$this->table} 
                WHERE employee_id = :employee_id AND service_id = :service_id";
        return $this->execute($sql, [
            'employee_id' => $employeeId,
            'service_id'  => $serviceId
        ]);
    }

    /**
     * Xóa toàn bộ dịch vụ phân công của nhân viên (khi xóa nhân viên)
     */
    public function deleteByEmployee(int $employeeId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE employee_id = :employee_id";
        return $this->execute($sql, ['employee_id' => $employeeId]);
    }
}
