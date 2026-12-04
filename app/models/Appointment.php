<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model Appointment - Quản lý CSDL bảng `appointments` (Lịch hẹn dịch vụ Spa)
 */
class Appointment extends Model
{
    protected string $table = 'appointments';

    /**
     * Tìm cuộc hẹn theo ID kèm thông tin KTV và tài khoản khách
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT a.*, 
                       e.employee_code, e.title AS employee_title,
                       eu.full_name AS employee_name, eu.phone AS employee_phone, eu.avatar AS employee_avatar,
                       u.email AS user_email
                FROM {$this->table} a
                LEFT JOIN employees e ON a.employee_id = e.id
                LEFT JOIN users eu ON e.user_id = eu.id
                LEFT JOIN users u ON a.user_id = u.id
                WHERE a.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm chi tiết cuộc hẹn đầy đủ kèm thông tin KTV, tài khoản khách và tổng hợp dịch vụ
     */
    public function findWithDetails(int $id): ?array
    {
        $sql = "SELECT a.*, 
                       e.employee_code, e.title AS employee_title,
                       eu.full_name AS employee_name, eu.phone AS employee_phone, eu.avatar AS employee_avatar,
                       u.email AS user_email,
                       (SELECT GROUP_CONCAT(CONCAT(s.name, ' (', aps.duration_minutes, 'p)') SEPARATOR ', ')
                        FROM appointment_services aps
                        LEFT JOIN services s ON aps.service_id = s.id
                        WHERE aps.appointment_id = a.id) AS services_summary
                FROM {$this->table} a
                LEFT JOIN employees e ON a.employee_id = e.id
                LEFT JOIN users eu ON e.user_id = eu.id
                LEFT JOIN users u ON a.user_id = u.id
                WHERE a.id = :id
                LIMIT 1";

        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Tìm cuộc hẹn theo mã đặt lịch (appointment_code)
     */
    public function findByCode(string $code): ?array
    {
        $sql = "SELECT a.*, 
                       e.employee_code, e.title AS employee_title,
                       eu.full_name AS employee_name, eu.phone AS employee_phone, eu.avatar AS employee_avatar
                FROM {$this->table} a
                JOIN employees e ON a.employee_id = e.id
                JOIN users eu ON e.user_id = eu.id
                WHERE a.appointment_code = :code
                LIMIT 1";

        return $this->fetch($sql, ['code' => trim($code)]);
    }

    /**
     * Kiểm tra mã cuộc hẹn đã tồn tại hay chưa
     */
    public function codeExists(string $code): bool
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE appointment_code = :code";
        $result = $this->fetch($sql, ['code' => trim($code)]);
        return ((int) ($result['total'] ?? 0)) > 0;
    }

    /**
     * Lấy danh sách cuộc hẹn của khách hàng có phân trang và lọc
     */
    public function getByUserPaginated(int $userId, int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT a.*, 
                       e.employee_code, e.title AS employee_title,
                       eu.full_name AS employee_name, eu.avatar AS employee_avatar
                FROM {$this->table} a
                JOIN employees e ON a.employee_id = e.id
                JOIN users eu ON e.user_id = eu.id
                WHERE a.user_id = :user_id";
        $params = ['user_id' => $userId];

        // Lọc theo trạng thái
        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'], true)) {
            $sql .= " AND a.status = :status";
            $params['status'] = $filters['status'];
        }

        // Lọc theo ngày
        if (!empty($filters['date'])) {
            $sql .= " AND a.appointment_date = :date";
            $params['date'] = $filters['date'];
        }

        $sql .= " ORDER BY a.appointment_date DESC, a.start_time DESC LIMIT :offset, :per_page";

        $db = $this->db;
        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':per_page', $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số cuộc hẹn của khách hàng khớp bộ lọc
     */
    public function getUserTotalCount(int $userId, array $filters = []): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE user_id = :user_id";
        $params = ['user_id' => $userId];

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'], true)) {
            $sql .= " AND status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['date'])) {
            $sql .= " AND appointment_date = :date";
            $params['date'] = $filters['date'];
        }

        $result = $this->fetch($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Lấy các cuộc hẹn bị xung đột thời gian với khoảng dự kiến của nhân viên
     * Công thức giao nhau: newStart < existingEnd AND newEnd > existingStart
     * Lưu ý: Không xét các cuộc hẹn đã hủy ('cancelled')
     */
    public function getConflictingAppointments(int $employeeId, string $date, string $startTime, string $endTime, ?int $excludeId = null): array
    {
        $sql = "SELECT id, appointment_code, start_time, end_time, status
                FROM {$this->table}
                WHERE employee_id = :employee_id
                  AND appointment_date = :date
                  AND status NOT IN ('cancelled')
                  AND start_time < :end_time
                  AND end_time > :start_time";
        $params = [
            'employee_id' => $employeeId,
            'date'        => $date,
            'start_time'  => $startTime,
            'end_time'    => $endTime
        ];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        return $this->fetchAll($sql, $params);
    }

    /**
     * Đếm số cuộc hẹn của nhân viên trong ngày cụ thể (dùng làm tie-breaker khi auto-assign)
     */
    public function getAppointmentsCountForEmployeeOnDate(int $employeeId, string $date): int
    {
        $sql = "SELECT COUNT(*) AS total 
                FROM {$this->table} 
                WHERE employee_id = :employee_id 
                  AND appointment_date = :date 
                  AND status NOT IN ('cancelled')";
        $result = $this->fetch($sql, [
            'employee_id' => $employeeId,
            'date'        => $date
        ]);

        return (int) ($result['total'] ?? 0);
    }

    /**
     * Tạo cuộc hẹn mới
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
                    appointment_code, user_id, employee_id, customer_name, customer_phone, customer_email,
                    appointment_date, start_time, end_time, total_duration, buffer_minutes,
                    subtotal, voucher_id, voucher_code, discount_amount, total_price,
                    payment_method, payment_status, status, health_notes, room, staff_notes,
                    created_at, updated_at
                ) VALUES (
                    :appointment_code, :user_id, :employee_id, :customer_name, :customer_phone, :customer_email,
                    :appointment_date, :start_time, :end_time, :total_duration, :buffer_minutes,
                    :subtotal, :voucher_id, :voucher_code, :discount_amount, :total_price,
                    :payment_method, :payment_status, :status, :health_notes, :room, :staff_notes,
                    NOW(), NOW()
                )";

        $this->execute($sql, [
            'appointment_code' => $data['appointment_code'],
            'user_id'          => (int) $data['user_id'],
            'employee_id'      => (int) $data['employee_id'],
            'customer_name'    => trim($data['customer_name']),
            'customer_phone'   => trim($data['customer_phone']),
            'customer_email'   => !empty($data['customer_email']) ? trim($data['customer_email']) : null,
            'appointment_date' => $data['appointment_date'],
            'start_time'       => $data['start_time'],
            'end_time'         => $data['end_time'],
            'total_duration'   => (int) $data['total_duration'],
            'buffer_minutes'   => (int) ($data['buffer_minutes'] ?? 15),
            'subtotal'         => (float) $data['subtotal'],
            'voucher_id'       => !empty($data['voucher_id']) ? (int) $data['voucher_id'] : null,
            'voucher_code'     => !empty($data['voucher_code']) ? trim($data['voucher_code']) : null,
            'discount_amount'  => (float) ($data['discount_amount'] ?? 0.00),
            'total_price'      => (float) $data['total_price'],
            'payment_method'   => in_array($data['payment_method'] ?? '', ['COD', 'bank_transfer'], true) ? $data['payment_method'] : 'COD',
            'payment_status'   => in_array($data['payment_status'] ?? '', ['unpaid', 'paid', 'refunded'], true) ? $data['payment_status'] : 'unpaid',
            'status'           => in_array($data['status'] ?? '', ['pending', 'confirmed'], true) ? $data['status'] : 'pending',
            'health_notes'     => !empty($data['health_notes']) ? trim($data['health_notes']) : null,
            'room'             => !empty($data['room']) ? trim($data['room']) : null,
            'staff_notes'      => !empty($data['staff_notes']) ? trim($data['staff_notes']) : null
        ]);

        return (int) $this->lastInsertId();
    }

    /**
     * Cập nhật trạng thái cuộc hẹn
     */
    public function updateStatus(int $id, string $status, ?string $reason = null): bool
    {
        $fields = ['status = :status', 'updated_at = NOW()'];
        $params = ['id' => $id, 'status' => $status];

        if ($status === 'cancelled') {
            $fields[] = 'cancelled_at = NOW()';
            $fields[] = 'cancelled_reason = :reason';
            $params['reason'] = $reason ?? 'Hủy lịch hẹn';
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->execute($sql, $params);
    }

    /**
     * Khách hàng hủy cuộc hẹn hợp lệ
     */
    public function cancel(int $id, string $reason = 'Khách hàng tự hủy trên website'): bool
    {
        return $this->updateStatus($id, 'cancelled', $reason);
    }

    /**
     * Lấy danh sách cuộc hẹn của Nhân viên/Kỹ thuật viên có phân trang và bộ lọc
     */
    public function getByEmployeePaginated(int $employeeId, int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT a.*, 
                       u.email AS user_email, u.avatar AS customer_avatar
                FROM {$this->table} a
                JOIN users u ON a.user_id = u.id
                WHERE a.employee_id = :employee_id";
        $params = ['employee_id' => $employeeId];

        // 1. Tìm kiếm theo từ khóa (Mã lịch hẹn, Tên khách hàng, SĐT)
        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (a.appointment_code LIKE :search OR a.customer_name LIKE :search_name OR a.customer_phone LIKE :search_phone)";
            $params['search'] = $search;
            $params['search_name'] = $search;
            $params['search_phone'] = $search;
        }

        // 2. Lọc theo trạng thái
        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'], true)) {
            $sql .= " AND a.status = :status";
            $params['status'] = $filters['status'];
        }

        // 3. Lọc theo ngày cụ thể hoặc khoảng ngày
        $dateFilter = $filters['date'] ?? $filters['date_filter'] ?? '';
        if ($dateFilter === 'today') {
            $sql .= " AND a.appointment_date = CURDATE()";
        } elseif ($dateFilter === 'upcoming') {
            $sql .= " AND a.appointment_date > CURDATE()";
        } elseif ($dateFilter === 'past') {
            $sql .= " AND a.appointment_date < CURDATE()";
        } elseif ($dateFilter === 'this_week') {
            $sql .= " AND YEARWEEK(a.appointment_date, 1) = YEARWEEK(CURDATE(), 1)";
        } elseif (!empty($dateFilter) && $dateFilter !== 'all') {
            $sql .= " AND a.appointment_date = :date";
            $params['date'] = $dateFilter;
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND a.appointment_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }
        if (!empty($filters['to_date'])) {
            $sql .= " AND a.appointment_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $sql .= " ORDER BY a.appointment_date DESC, a.start_time ASC LIMIT :offset, :per_page";

        $db = $this->db;
        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':per_page', $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số cuộc hẹn của nhân viên khớp bộ lọc
     */
    public function getEmployeeTotalCount(int $employeeId, array $filters = []): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} a WHERE a.employee_id = :employee_id";
        $params = ['employee_id' => $employeeId];

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (a.appointment_code LIKE :search OR a.customer_name LIKE :search_name OR a.customer_phone LIKE :search_phone)";
            $params['search'] = $search;
            $params['search_name'] = $search;
            $params['search_phone'] = $search;
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'], true)) {
            $sql .= " AND a.status = :status";
            $params['status'] = $filters['status'];
        }

        $dateFilter = $filters['date'] ?? $filters['date_filter'] ?? '';
        if ($dateFilter === 'today') {
            $sql .= " AND a.appointment_date = CURDATE()";
        } elseif ($dateFilter === 'upcoming') {
            $sql .= " AND a.appointment_date > CURDATE()";
        } elseif ($dateFilter === 'past') {
            $sql .= " AND a.appointment_date < CURDATE()";
        } elseif ($dateFilter === 'this_week') {
            $sql .= " AND YEARWEEK(a.appointment_date, 1) = YEARWEEK(CURDATE(), 1)";
        } elseif (!empty($dateFilter) && $dateFilter !== 'all') {
            $sql .= " AND a.appointment_date = :date";
            $params['date'] = $dateFilter;
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND a.appointment_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }
        if (!empty($filters['to_date'])) {
            $sql .= " AND a.appointment_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $result = $this->fetch($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Lấy danh sách lịch hẹn hôm nay của nhân viên (Sắp xếp theo start_time tăng dần)
     */
    public function getEmployeeTodayAppointments(int $employeeId): array
    {
        $sql = "SELECT a.*, u.email AS user_email, u.avatar AS customer_avatar
                FROM {$this->table} a
                JOIN users u ON a.user_id = u.id
                WHERE a.employee_id = :employee_id 
                  AND a.appointment_date = CURDATE()
                ORDER BY a.start_time ASC";

        return $this->fetchAll($sql, ['employee_id' => $employeeId]);
    }

    /**
     * Lấy các lịch hẹn sắp tới trong tương lai của nhân viên
     */
    public function getEmployeeUpcomingAppointments(int $employeeId, int $limit = 5): array
    {
        $sql = "SELECT a.*, u.email AS user_email, u.avatar AS customer_avatar
                FROM {$this->table} a
                JOIN users u ON a.user_id = u.id
                WHERE a.employee_id = :employee_id 
                  AND a.appointment_date > CURDATE()
                  AND a.status IN ('pending', 'confirmed')
                ORDER BY a.appointment_date ASC, a.start_time ASC
                LIMIT :limit";

        $db = $this->db;
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':employee_id', $employeeId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê KPI tổng quan trên Staff Dashboard
     */
    public function getEmployeeDashboardStats(int $employeeId): array
    {
        $sql = "SELECT 
                    COUNT(CASE WHEN appointment_date = CURDATE() AND status != 'cancelled' THEN 1 END) AS today_active,
                    COUNT(CASE WHEN appointment_date = CURDATE() THEN 1 END) AS today_total,
                    COUNT(CASE WHEN appointment_date = CURDATE() AND status IN ('pending', 'confirmed') THEN 1 END) AS today_pending_confirmed,
                    COUNT(CASE WHEN appointment_date = CURDATE() AND status = 'in_progress' THEN 1 END) AS today_in_progress,
                    COUNT(CASE WHEN appointment_date = CURDATE() AND status = 'completed' THEN 1 END) AS today_completed,
                    COUNT(CASE WHEN appointment_date = CURDATE() AND status = 'cancelled' THEN 1 END) AS today_cancelled,
                    COUNT(CASE WHEN appointment_date = CURDATE() AND status = 'no_show' THEN 1 END) AS today_no_show,
                    COUNT(CASE WHEN appointment_date > CURDATE() AND status IN ('pending', 'confirmed') THEN 1 END) AS upcoming_total,
                    COUNT(*) AS total_assigned
                FROM {$this->table}
                WHERE employee_id = :employee_id";

        $result = $this->fetch($sql, ['employee_id' => $employeeId]);

        return [
            'today_total'             => (int) ($result['today_total'] ?? 0),
            'today_active'            => (int) ($result['today_active'] ?? 0),
            'today_pending_confirmed' => (int) ($result['today_pending_confirmed'] ?? 0),
            'today_in_progress'       => (int) ($result['today_in_progress'] ?? 0),
            'today_completed'         => (int) ($result['today_completed'] ?? 0),
            'today_cancelled'         => (int) ($result['today_cancelled'] ?? 0),
            'today_no_show'           => (int) ($result['today_no_show'] ?? 0),
            'upcoming_total'          => (int) ($result['upcoming_total'] ?? 0),
            'total_assigned'          => (int) ($result['total_assigned'] ?? 0)
        ];
    }

    /**
     * Lấy khách hàng trọng tâm tiếp theo trong ngày (Focal Next Client)
     * Ưu tiên: Ca đang diễn ra (in_progress) hoặc ca sắp tới sớm nhất (confirmed)
     */
    public function getEmployeeFocalAppointment(int $employeeId): ?array
    {
        // 1. Kiểm tra ca đang thực hiện
        $sqlInProgress = "SELECT a.*, u.email AS user_email, u.avatar AS customer_avatar
                          FROM {$this->table} a
                          JOIN users u ON a.user_id = u.id
                          WHERE a.employee_id = :employee_id 
                            AND a.appointment_date = CURDATE()
                            AND a.status = 'in_progress'
                          ORDER BY a.start_time ASC
                          LIMIT 1";
        $inProgress = $this->fetch($sqlInProgress, ['employee_id' => $employeeId]);
        if ($inProgress) {
            return $inProgress;
        }

        // 2. Ca tiếp theo sớm nhất chưa phục vụ
        $sqlNext = "SELECT a.*, u.email AS user_email, u.avatar AS customer_avatar
                    FROM {$this->table} a
                    JOIN users u ON a.user_id = u.id
                    WHERE a.employee_id = :employee_id 
                      AND a.appointment_date = CURDATE()
                      AND a.status = 'confirmed'
                    ORDER BY a.start_time ASC
                    LIMIT 1";

        return $this->fetch($sqlNext, ['employee_id' => $employeeId]);
    }

    /**
     * Lấy toàn bộ lịch hẹn của nhân viên trong khoảng thời gian (dùng cho Lịch tuần)
     */
    public function getEmployeeAppointmentsBetweenDates(int $employeeId, string $startDate, string $endDate): array
    {
        $sql = "SELECT a.*, u.email AS user_email
                FROM {$this->table} a
                JOIN users u ON a.user_id = u.id
                WHERE a.employee_id = :employee_id
                  AND a.appointment_date BETWEEN :start_date AND :end_date
                ORDER BY a.appointment_date ASC, a.start_time ASC";

        return $this->fetchAll($sql, [
            'employee_id' => $employeeId,
            'start_date'  => $startDate,
            'end_date'    => $endDate
        ]);
    }
}
