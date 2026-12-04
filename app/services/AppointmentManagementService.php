<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Appointment;
use App\Models\AppointmentService as AppointmentServiceModel;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\EmployeeService as EmployeeServiceModel;
use App\Models\EmployeeTimeOff;
use PDO;
use Throwable;

/**
 * Service AppointmentManagementService - Quản lý nghiệp vụ toàn bộ lịch hẹn dành cho Admin
 * 
 * Đảm bảo:
 * - Admin xem và điều phối lịch hẹn của toàn bộ khách hàng và nhân viên.
 * - Kiểm soát máy trạng thái chuyển đổi nghiêm ngặt, tuân thủ quy tắc 30 phút No-show và Terminal States.
 * - Hỗ trợ điều phối đổi chuyên viên (Reassign) an toàn trong Transaction với kiểm tra Chuyên môn, Ca trực, Ngày nghỉ và Xung đột giờ.
 * - Khóa hàng Pessimistic Locking (SELECT ... FOR UPDATE) chống Race Condition.
 */
class AppointmentManagementService
{
    protected PDO $db;
    protected Appointment $appointmentModel;
    protected AppointmentServiceModel $appointmentServiceModel;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->appointmentModel = new Appointment();
        $this->appointmentServiceModel = new AppointmentServiceModel();
    }

    /**
     * Lấy danh sách lịch hẹn phân trang kèm bộ lọc đa năng cho Admin
     */
    public function getPaginatedAppointments(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT a.*, 
                       e.employee_code, e.title AS employee_title,
                       eu.full_name AS employee_name, eu.phone AS employee_phone, eu.avatar AS employee_avatar,
                       u.email AS user_email,
                       (SELECT GROUP_CONCAT(CONCAT(s.name, ' (', aps.duration_minutes, 'p)') SEPARATOR ', ')
                        FROM appointment_services aps
                        LEFT JOIN services s ON aps.service_id = s.id
                        WHERE aps.appointment_id = a.id) AS services_summary
                FROM appointments a
                LEFT JOIN employees e ON a.employee_id = e.id
                LEFT JOIN users eu ON e.user_id = eu.id
                LEFT JOIN users u ON a.user_id = u.id
                WHERE 1=1";

        $params = [];

        // 1. Tìm kiếm theo từ khóa (Mã lịch hẹn, Tên khách hàng, SĐT)
        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (a.appointment_code LIKE :search 
                           OR a.customer_name LIKE :search_name 
                           OR a.customer_phone LIKE :search_phone)";
            $params['search'] = $search;
            $params['search_name'] = $search;
            $params['search_phone'] = $search;
        }

        // 2. Lọc theo trạng thái
        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'], true)) {
            $sql .= " AND a.status = :status";
            $params['status'] = $filters['status'];
        }

        // 3. Lọc theo nhân viên phụ trách
        if (!empty($filters['employee_id']) && is_numeric($filters['employee_id'])) {
            $sql .= " AND a.employee_id = :employee_id";
            $params['employee_id'] = (int) $filters['employee_id'];
        }

        // 4. Lọc theo dịch vụ
        if (!empty($filters['service_id']) && is_numeric($filters['service_id'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM appointment_services aps2 WHERE aps2.appointment_id = a.id AND aps2.service_id = :service_id)";
            $params['service_id'] = (int) $filters['service_id'];
        }

        // 5. Lọc theo ngày / khoảng ngày
        $dateFilter = $filters['date'] ?? '';
        if ($dateFilter === 'today') {
            $sql .= " AND a.appointment_date = CURDATE()";
        } elseif ($dateFilter === 'tomorrow') {
            $sql .= " AND a.appointment_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY)";
        } elseif (!empty($dateFilter) && $dateFilter !== 'all' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter)) {
            $sql .= " AND a.appointment_date = :date_val";
            $params['date_val'] = $dateFilter;
        }

        if (!empty($filters['from_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['from_date'])) {
            $sql .= " AND a.appointment_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }
        if (!empty($filters['to_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['to_date'])) {
            $sql .= " AND a.appointment_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        // Sắp xếp
        $sort = $filters['sort'] ?? 'date-desc';
        $sql .= match ($sort) {
            'date-asc'   => " ORDER BY a.appointment_date ASC, a.start_time ASC",
            'price-desc' => " ORDER BY a.total_price DESC, a.id DESC",
            'price-asc'  => " ORDER BY a.total_price ASC, a.id ASC",
            default      => " ORDER BY a.appointment_date DESC, a.start_time DESC"
        };

        $sql .= " LIMIT :offset, :per_page";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':per_page', $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số lịch hẹn khớp bộ lọc cho Admin
     */
    public function getTotalCount(array $filters = []): int
    {
        $sql = "SELECT COUNT(DISTINCT a.id) FROM appointments a WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';
            $sql .= " AND (a.appointment_code LIKE :search 
                           OR a.customer_name LIKE :search_name 
                           OR a.customer_phone LIKE :search_phone)";
            $params['search'] = $search;
            $params['search_name'] = $search;
            $params['search_phone'] = $search;
        }

        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'], true)) {
            $sql .= " AND a.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['employee_id']) && is_numeric($filters['employee_id'])) {
            $sql .= " AND a.employee_id = :employee_id";
            $params['employee_id'] = (int) $filters['employee_id'];
        }

        if (!empty($filters['service_id']) && is_numeric($filters['service_id'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM appointment_services aps2 WHERE aps2.appointment_id = a.id AND aps2.service_id = :service_id)";
            $params['service_id'] = (int) $filters['service_id'];
        }

        $dateFilter = $filters['date'] ?? '';
        if ($dateFilter === 'today') {
            $sql .= " AND a.appointment_date = CURDATE()";
        } elseif ($dateFilter === 'tomorrow') {
            $sql .= " AND a.appointment_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY)";
        } elseif (!empty($dateFilter) && $dateFilter !== 'all' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter)) {
            $sql .= " AND a.appointment_date = :date_val";
            $params['date_val'] = $dateFilter;
        }

        if (!empty($filters['from_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['from_date'])) {
            $sql .= " AND a.appointment_date >= :from_date";
            $params['from_date'] = $filters['from_date'];
        }
        if (!empty($filters['to_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['to_date'])) {
            $sql .= " AND a.appointment_date <= :to_date";
            $params['to_date'] = $filters['to_date'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy chi tiết lịch hẹn kèm danh sách snapshot dịch vụ
     */
    public function getAppointmentDetail(int $id): ?array
    {
        $appointment = $this->appointmentModel->findWithDetails($id);
        if (!$appointment) {
            return null;
        }

        $services = $this->appointmentServiceModel->getByAppointmentId($id);
        $appointment['services'] = $services;

        return $appointment;
    }

    /**
     * Lấy dữ liệu lịch biểu cho Calendar View theo ngày
     */
    public function getCalendarData(string $date, ?int $employeeId = null): array
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = date('Y-m-d');
        }

        // Lấy danh sách nhân viên đang active
        $empSql = "SELECT e.id, e.employee_code, e.title, u.full_name, u.avatar
                   FROM employees e
                   JOIN users u ON e.user_id = u.id
                   WHERE e.status = 'active'";
        $empParams = [];
        if ($employeeId !== null && $employeeId > 0) {
            $empSql .= " AND e.id = :emp_id";
            $empParams['emp_id'] = $employeeId;
        }
        $empSql .= " ORDER BY e.id ASC";
        $empStmt = $this->db->prepare($empSql);
        $empStmt->execute($empParams);
        $employees = $empStmt->fetchAll(PDO::FETCH_ASSOC);

        // Lấy các lịch hẹn trong ngày này
        $apptSql = "SELECT a.*, 
                           eu.full_name AS employee_name,
                           (SELECT GROUP_CONCAT(s.name SEPARATOR ', ')
                            FROM appointment_services aps
                            LEFT JOIN services s ON aps.service_id = s.id
                            WHERE aps.appointment_id = a.id) AS services_summary
                    FROM appointments a
                    LEFT JOIN employees e ON a.employee_id = e.id
                    LEFT JOIN users eu ON e.user_id = eu.id
                    WHERE a.appointment_date = :apt_date";
        $apptParams = ['apt_date' => $date];
        if ($employeeId !== null && $employeeId > 0) {
            $apptSql .= " AND a.employee_id = :emp_id";
            $apptParams['emp_id'] = $employeeId;
        }
        $apptSql .= " ORDER BY a.start_time ASC";
        $apptStmt = $this->db->prepare($apptSql);
        $apptStmt->execute($apptParams);
        $appointments = $apptStmt->fetchAll(PDO::FETCH_ASSOC);

        // Gom nhóm theo KTV
        $appointmentsByEmployee = [];
        foreach ($appointments as $apt) {
            $eid = (int) $apt['employee_id'];
            if (!isset($appointmentsByEmployee[$eid])) {
                $appointmentsByEmployee[$eid] = [];
            }
            $appointmentsByEmployee[$eid][] = $apt;
        }

        return [
            'date'                   => $date,
            'employees'              => $employees,
            'appointments'           => $appointments,
            'appointmentsByEmployee' => $appointmentsByEmployee
        ];
    }

    /**
     * Cập nhật trạng thái lịch hẹn dành cho Admin với Pessimistic Concurrency
     */
    public function updateStatus(int $id, string $targetStatus, ?string $reason = null, ?int $currentTime = null): array
    {
        $targetStatus = strtolower(trim($targetStatus));
        $validStatuses = ['confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'];
        if (!in_array($targetStatus, $validStatuses, true)) {
            return ['success' => false, 'message' => "Trạng thái '{$targetStatus}' không hợp lệ."];
        }

        $inTx = $this->db->inTransaction();
        if (!$inTx) {
            $this->db->beginTransaction();
        }

        try {
            // Khóa dòng pessimistic lock
            $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $id]);
            $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$appointment) {
                if (!$inTx) $this->db->rollBack();
                return ['success' => false, 'message' => 'Lịch hẹn không tồn tại.'];
            }

            $currentStatus = $appointment['status'];

            // 1. Không thay đổi gì
            if ($currentStatus === $targetStatus) {
                if (!$inTx) $this->db->rollBack();
                return ['success' => false, 'message' => "Lịch hẹn hiện đã ở trạng thái '{$currentStatus}'."];
            }

            // 2. Chặn thay đổi từ trạng thái kết thúc (Terminal states)
            $terminalStates = ['completed', 'cancelled', 'no_show'];
            if (in_array($currentStatus, $terminalStates, true)) {
                if (!$inTx) $this->db->rollBack();
                return [
                    'success' => false, 
                    'message' => "Lịch hẹn đã kết thúc ở trạng thái '{$currentStatus}', không thể thay đổi trạng thái nữa."
                ];
            }

            // 3. Kiểm tra tính hợp lệ của từng bước chuyển
            switch ($currentStatus) {
                case 'pending':
                    if (!in_array($targetStatus, ['confirmed', 'cancelled'], true)) {
                        if (!$inTx) $this->db->rollBack();
                        return ['success' => false, 'message' => "Lịch hẹn đang chờ duyệt ('pending') chỉ có thể chuyển sang 'confirmed' hoặc 'cancelled'."];
                    }
                    break;

                case 'confirmed':
                    if (!in_array($targetStatus, ['in_progress', 'cancelled', 'no_show'], true)) {
                        if (!$inTx) $this->db->rollBack();
                        return ['success' => false, 'message' => "Lịch hẹn đã xác nhận ('confirmed') chỉ có thể chuyển sang 'in_progress', 'no_show' hoặc 'cancelled'."];
                    }

                    // Kiểm tra quy tắc 30 phút cho No-show
                    if ($targetStatus === 'no_show') {
                        $aptDate = $appointment['appointment_date'] ?? '';
                        $startTime = $appointment['start_time'] ?? '';
                        $aptTimestamp = strtotime("{$aptDate} {$startTime}");
                        $now = $currentTime ?? time();
                        if ($aptTimestamp !== false && $now < ($aptTimestamp + 1800)) {
                            if (!$inTx) $this->db->rollBack();
                            return [
                                'success' => false, 
                                'message' => 'Chỉ được đánh dấu khách vắng mặt (No-show) sau giờ hẹn ít nhất 30 phút.'
                            ];
                        }
                    }
                    break;

                case 'in_progress':
                    if ($targetStatus !== 'completed') {
                        if (!$inTx) $this->db->rollBack();
                        return ['success' => false, 'message' => "Ca phục vụ đang diễn ra ('in_progress') chỉ có thể chuyển sang 'completed' (Hoàn thành)."];
                    }
                    break;
            }

            // 4. Cập nhật vào DB
            $sql = "UPDATE appointments SET status = :status, updated_at = NOW()";
            $updateParams = ['id' => $id, 'status' => $targetStatus];

            if ($targetStatus === 'cancelled') {
                $sql .= ", cancelled_at = NOW(), cancelled_reason = :reason";
                $updateParams['reason'] = !empty($reason) ? trim($reason) : 'Quản trị viên hủy lịch';
            }

            $sql .= " WHERE id = :id";
            $upStmt = $this->db->prepare($sql);
            $upStmt->execute($updateParams);

            if (!$inTx) {
                $this->db->commit();
            }

            $statusLabels = [
                'confirmed'   => 'Đã xác nhận',
                'in_progress' => 'Đang phục vụ',
                'completed'   => 'Đã hoàn tất',
                'cancelled'   => 'Đã hủy',
                'no_show'     => 'Khách vắng mặt (No-show)'
            ];

            return [
                'success' => true,
                'message' => "Đã cập nhật trạng thái lịch hẹn #{$appointment['appointment_code']} sang [" . ($statusLabels[$targetStatus] ?? $targetStatus) . "].",
                'status'  => $targetStatus
            ];
        } catch (Throwable $e) {
            if (!$inTx && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("[AppointmentManagementService::updateStatus] Lỗi: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống khi cập nhật trạng thái: ' . $e->getMessage()];
        }
    }

    /**
     * Điều phối thay đổi Chuyên viên (Reassign Therapist) an toàn trong Transaction
     */
    public function reassignEmployee(int $id, int $newEmployeeId): array
    {
        $inTx = $this->db->inTransaction();
        if (!$inTx) {
            $this->db->beginTransaction();
        }

        try {
            // Khóa dòng lịch hẹn
            $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $id]);
            $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$appointment) {
                if (!$inTx) $this->db->rollBack();
                return ['success' => false, 'message' => 'Lịch hẹn không tồn tại.'];
            }

            // Chặn thay đổi nếu lịch hẹn đã kết thúc
            if (in_array($appointment['status'], ['completed', 'cancelled', 'no_show'], true)) {
                if (!$inTx) $this->db->rollBack();
                return ['success' => false, 'message' => "Không thể điều phối KTV cho lịch hẹn đã ở trạng thái kết thúc '{$appointment['status']}'."];
            }

            // Nếu gán trùng KTV hiện tại
            if ((int) $appointment['employee_id'] === $newEmployeeId) {
                if (!$inTx) $this->db->rollBack();
                return ['success' => false, 'message' => 'Kỹ thuật viên này hiện đang phụ trách lịch hẹn.'];
            }

            // 1. Kiểm tra KTV mới có tồn tại và đang active không
            $empStmt = $this->db->prepare("SELECT e.*, u.full_name FROM employees e JOIN users u ON e.user_id = u.id WHERE e.id = :eid AND e.status = 'active'");
            $empStmt->execute(['eid' => $newEmployeeId]);
            $newEmployee = $empStmt->fetch(PDO::FETCH_ASSOC);

            if (!$newEmployee) {
                if (!$inTx) $this->db->rollBack();
                return ['success' => false, 'message' => 'Kỹ thuật viên mới không tồn tại hoặc hiện không hoạt động.'];
            }

            // 2. Kiểm tra Chuyên môn KTV mới (Phải phụ trách toàn bộ dịch vụ trong lịch hẹn)
            $srvStmt = $this->db->prepare("SELECT service_id, service_name FROM appointment_services WHERE appointment_id = :id");
            $srvStmt->execute(['id' => $id]);
            $apptServices = $srvStmt->fetchAll(PDO::FETCH_ASSOC);

            $empSrvModel = new EmployeeServiceModel();
            $empServiceIds = $empSrvModel->getServiceIdsByEmployee($newEmployeeId);

            foreach ($apptServices as $srv) {
                $sid = (int) $srv['service_id'];
                if (!in_array($sid, $empServiceIds, true)) {
                    if (!$inTx) $this->db->rollBack();
                    return [
                        'success' => false, 
                        'message' => "Kỹ thuật viên [{$newEmployee['full_name']}] không có chuyên môn thực hiện dịch vụ [{$srv['service_name']}]."
                    ];
                }
            }

            // 3. Kiểm tra Lịch ca làm việc trong tuần của KTV mới
            $aptDate = $appointment['appointment_date'];
            $dow = (int) date('N', strtotime($aptDate));
            $schedModel = new EmployeeSchedule();
            $shift = $schedModel->getByEmployeeAndDay($newEmployeeId, $dow);

            if (!$shift || (int) $shift['is_working'] !== 1) {
                if (!$inTx) $this->db->rollBack();
                return [
                    'success' => false, 
                    'message' => "Kỹ thuật viên [{$newEmployee['full_name']}] có lịch nghỉ định kỳ vào ngày này."
                ];
            }

            // Kiểm tra giờ bắt đầu/kết thúc ca làm việc
            if ($appointment['start_time'] < $shift['start_time'] || $appointment['end_time'] > $shift['end_time']) {
                if (!$inTx) $this->db->rollBack();
                return [
                    'success' => false, 
                    'message' => "Khung giờ hẹn ({$appointment['start_time']} - {$appointment['end_time']}) nằm ngoài ca làm việc của chuyên viên ({$shift['start_time']} - {$shift['end_time']})."
                ];
            }

            // 4. Kiểm tra Ngày nghỉ phép đã được duyệt của KTV mới
            $timeOffModel = new EmployeeTimeOff();
            $timeOffs = $timeOffModel->getByEmployee($newEmployeeId);
            foreach ($timeOffs as $to) {
                if ($to['status'] === 'approved' && $aptDate >= $to['start_date'] && $aptDate <= $to['end_date']) {
                    if (!$inTx) $this->db->rollBack();
                    return [
                        'success' => false, 
                        'message' => "Kỹ thuật viên [{$newEmployee['full_name']}] đang trong kỳ nghỉ phép đã duyệt vào ngày {$aptDate}."
                    ];
                }
            }

            // 5. Kiểm tra Xung đột giờ hẹn với các lịch khác của KTV mới
            $conflictSql = "SELECT id, appointment_code, start_time, end_time FROM appointments 
                            WHERE employee_id = :new_eid 
                              AND appointment_date = :apt_date 
                              AND id != :id 
                              AND status NOT IN ('cancelled', 'no_show')
                              AND (start_time < :end_time AND end_time > :start_time)
                            LIMIT 1";
            $confStmt = $this->db->prepare($conflictSql);
            $confStmt->execute([
                'new_eid'    => $newEmployeeId,
                'apt_date'   => $aptDate,
                'id'         => $id,
                'start_time' => $appointment['start_time'],
                'end_time'   => $appointment['end_time']
            ]);
            $conflictAppt = $confStmt->fetch(PDO::FETCH_ASSOC);

            if ($conflictAppt) {
                if (!$inTx) $this->db->rollBack();
                return [
                    'success' => false, 
                    'message' => "Kỹ thuật viên [{$newEmployee['full_name']}] đã có lịch hẹn [#{$conflictAppt['appointment_code']}] từ {$conflictAppt['start_time']} đến {$conflictAppt['end_time']}."
                ];
            }

            // 6. Thực hiện đổi nhân viên (Bảo toàn nguyên vẹn snapshot giá và thời lượng)
            $updateSql = "UPDATE appointments SET employee_id = :new_eid, updated_at = NOW() WHERE id = :id";
            $upStmt = $this->db->prepare($updateSql);
            $upStmt->execute([
                'new_eid' => $newEmployeeId,
                'id'      => $id
            ]);

            if (!$inTx) {
                $this->db->commit();
            }

            return [
                'success' => true,
                'message' => "Đã điều phối thành công lịch hẹn #{$appointment['appointment_code']} cho chuyên viên [{$newEmployee['full_name']}]."
            ];
        } catch (Throwable $e) {
            if (!$inTx && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("[AppointmentManagementService::reassignEmployee] Lỗi: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống khi điều phối chuyên viên: ' . $e->getMessage()];
        }
    }
}
