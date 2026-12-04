<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model EmployeeTimeOff - Quản lý tương tác CSDL bảng `employee_time_off` (Ngày nghỉ phép của KTV)
 */
class EmployeeTimeOff extends Model
{
    protected string $table = 'employee_time_off';

    /**
     * Lấy danh sách ngày nghỉ có bộ lọc
     */
    public function getAllWithFilters(array $filters = []): array
    {
        $sql = "SELECT eto.*, 
                       e.employee_code, e.title AS employee_title,
                       u.full_name AS employee_name, u.email AS employee_email, u.phone AS employee_phone, u.avatar AS employee_avatar,
                       approver.full_name AS approver_name
                FROM {$this->table} eto
                JOIN employees e ON eto.employee_id = e.id
                JOIN users u ON e.user_id = u.id
                LEFT JOIN users approver ON eto.approved_by = approver.id
                WHERE 1=1";
        $params = [];

        // Lọc theo nhân viên
        if (!empty($filters['employee_id']) && is_numeric($filters['employee_id'])) {
            $sql .= " AND eto.employee_id = :employee_id";
            $params['employee_id'] = (int) $filters['employee_id'];
        }

        // Lọc theo trạng thái đơn nghỉ (pending, approved, rejected)
        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'approved', 'rejected'], true)) {
            $sql .= " AND eto.status = :status";
            $params['status'] = $filters['status'];
        }

        // Lọc theo khoảng ngày
        if (!empty($filters['from_date'])) {
            $sql .= " AND eto.end_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }
        if (!empty($filters['to_date'])) {
            $sql .= " AND eto.start_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $sql .= " ORDER BY eto.start_date DESC, eto.id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Tìm chi tiết ngày nghỉ theo ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT eto.*, 
                       e.employee_code, e.title AS employee_title,
                       u.full_name AS employee_name, u.email AS employee_email, u.phone AS employee_phone, u.avatar AS employee_avatar,
                       approver.full_name AS approver_name
                FROM {$this->table} eto
                JOIN employees e ON eto.employee_id = e.id
                JOIN users u ON e.user_id = u.id
                LEFT JOIN users approver ON eto.approved_by = approver.id
                WHERE eto.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Lấy danh sách ngày nghỉ của một nhân viên cụ thể
     */
    public function getByEmployee(int $employeeId): array
    {
        $sql = "SELECT eto.*, approver.full_name AS approver_name
                FROM {$this->table} eto
                LEFT JOIN users approver ON eto.approved_by = approver.id
                WHERE eto.employee_id = :employee_id
                ORDER BY eto.start_date DESC";

        return $this->fetchAll($sql, ['employee_id' => $employeeId]);
    }

    /**
     * Kiểm tra khoảng thời gian nghỉ có bị trùng với đơn nghỉ khác (chưa bị từ chối) của cùng nhân viên hay không
     */
    public function hasOverlappingTimeOff(int $employeeId, string $startDate, string $endDate, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table}
                WHERE employee_id = :employee_id
                  AND status != 'rejected'
                  AND (start_date <= :end_date AND end_date >= :start_date)";
        $params = [
            'employee_id' => $employeeId,
            'start_date'  => $startDate,
            'end_date'    => $endDate
        ];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $result = $this->fetch($sql, $params);
        return ((int) ($result['total'] ?? 0)) > 0;
    }

    /**
     * Kiểm tra các lịch hẹn đã xác nhận của nhân viên trong khoảng thời gian nghỉ
     * Trả về danh sách cuộc hẹn xung đột để cảnh báo Admin xử lý điều phối
     */
    public function getConflictingAppointments(int $employeeId, string $startDate, string $endDate): array
    {
        $sql = "SELECT a.*
                FROM appointments a
                WHERE a.employee_id = :employee_id
                  AND a.appointment_date BETWEEN :start_date AND :end_date
                  AND a.status NOT IN ('cancelled', 'completed')
                ORDER BY a.appointment_date ASC, a.start_time ASC";

        return $this->fetchAll($sql, [
            'employee_id' => $employeeId,
            'start_date'  => $startDate,
            'end_date'    => $endDate
        ]);
    }

    /**
     * Tạo đơn ngày nghỉ mới
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    employee_id, start_date, end_date, reason, status, approved_by, created_at, updated_at
                ) VALUES (
                    :employee_id, :start_date, :end_date, :reason, :status, :approved_by, NOW(), NOW()
                )";

        $this->execute($sql, [
            'employee_id' => (int) $data['employee_id'],
            'start_date'  => $data['start_date'],
            'end_date'    => $data['end_date'],
            'reason'      => $data['reason'] ?? null,
            'status'      => in_array($data['status'] ?? '', ['pending', 'approved', 'rejected'], true) ? $data['status'] : 'pending',
            'approved_by' => !empty($data['approved_by']) ? (int) $data['approved_by'] : null
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật thông tin ngày nghỉ
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['start_date'])) {
            $fields[] = 'start_date = :start_date';
            $params['start_date'] = $data['start_date'];
        }
        if (isset($data['end_date'])) {
            $fields[] = 'end_date = :end_date';
            $params['end_date'] = $data['end_date'];
        }
        if (array_key_exists('reason', $data)) {
            $fields[] = 'reason = :reason';
            $params['reason'] = $data['reason'];
        }
        if (isset($data['status']) && in_array($data['status'], ['pending', 'approved', 'rejected'], true)) {
            $fields[] = 'status = :status';
            $params['status'] = $data['status'];
        }
        if (array_key_exists('approved_by', $data)) {
            $fields[] = 'approved_by = :approved_by';
            $params['approved_by'] = !empty($data['approved_by']) ? (int) $data['approved_by'] : null;
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = 'updated_at = NOW()';
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->execute($sql, $params);
    }

    /**
     * Cập nhật trạng thái duyệt/từ chối ngày nghỉ
     */
    public function updateStatus(int $id, string $status, ?int $approvedBy = null): bool
    {
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return false;
        }

        $sql = "UPDATE {$this->table} 
                SET status = :status, approved_by = :approved_by, updated_at = NOW() 
                WHERE id = :id";
        return $this->execute($sql, [
            'id'          => $id,
            'status'      => $status,
            'approved_by' => $approvedBy
        ]);
    }

    /**
     * Xóa ngày nghỉ
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }

    /**
     * Xóa toàn bộ ngày nghỉ của nhân viên (khi xóa nhân viên)
     */
    public function deleteByEmployee(int $employeeId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE employee_id = :employee_id";
        return $this->execute($sql, ['employee_id' => $employeeId]);
    }
}
