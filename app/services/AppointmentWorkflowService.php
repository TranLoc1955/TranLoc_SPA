<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Appointment;
use App\Services\NotificationService;
use PDO;
use Throwable;

/**
 * Service AppointmentWorkflowService - Quản lý máy trạng thái (State Machine) và quy trình chuyển đổi trạng thái Lịch Hẹn
 * 
 * Đảm bảo:
 * - RBAC nghiêm ngặt: Nhân viên chỉ chuyển được lịch hẹn của chính mình.
 * - Chuyển đổi hợp lệ theo SRS:
 *     confirmed -> in_progress (Bắt đầu phục vụ)
 *     in_progress -> completed (Hoàn thành ca phục vụ)
 *     confirmed -> no_show (Chỉ khi đã quá giờ hẹn ít nhất 30 phút)
 * - pending -> confirmed: Chỉ Admin / Lễ tân được xác nhận.
 * - Trạng thái kết thúc (completed, cancelled, no_show): Khóa vĩnh viễn, không chuyển đổi tiếp.
 * - Chống Race Condition bằng Pessimistic Concurrency Control (SELECT ... FOR UPDATE trong Transaction).
 */
class AppointmentWorkflowService
{
    protected PDO $db;
    protected Appointment $appointmentModel;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->appointmentModel = new Appointment();
    }

    /**
     * Kiểm tra tính hợp lệ của việc chuyển đổi trạng thái
     *
     * @param string $currentStatus Trạng thái hiện tại
     * @param string $targetStatus Trạng thái muốn chuyển sang
     * @param string $role Vai trò người thực hiện (admin, staff, customer)
     * @param array|null $appointment Bản ghi lịch hẹn (dùng kiểm tra điều kiện thời gian cho no_show)
     * @param int|null $currentTime Thời điểm kiểm tra (timestamp, mặc định time())
     * @return array ['allowed' => bool, 'reason' => string]
     */
    public function canTransition(
        string $currentStatus, 
        string $targetStatus, 
        string $role = 'staff', 
        ?array $appointment = null,
        ?int $currentTime = null
    ): array {
        $currentStatus = strtolower(trim($currentStatus));
        $targetStatus = strtolower(trim($targetStatus));
        $role = strtolower(trim($role));

        // 1. Không thay đổi gì
        if ($currentStatus === $targetStatus) {
            return ['allowed' => false, 'reason' => "Lịch hẹn hiện đã ở trạng thái '{$currentStatus}'."];
        }

        // 2. Kiểm tra các trạng thái kết thúc (Terminal states)
        $terminalStates = ['completed', 'cancelled', 'no_show'];
        if (in_array($currentStatus, $terminalStates, true)) {
            return [
                'allowed' => false, 
                'reason' => "Lịch hẹn đã kết thúc ở trạng thái '{$currentStatus}', không thể thay đổi trạng thái nữa."
            ];
        }

        // 3. Quy tắc chi tiết theo trạng thái hiện tại
        switch ($currentStatus) {
            case 'pending':
                if ($targetStatus === 'confirmed') {
                    if ($role !== 'admin') {
                        return [
                            'allowed' => false, 
                            'reason' => 'Chỉ Quản trị viên/Lễ tân mới có quyền xác nhận lịch hẹn (Pending -> Confirmed) theo quy định RBAC.'
                        ];
                    }
                    return ['allowed' => true, 'reason' => 'Hợp lệ'];
                }
                if ($targetStatus === 'cancelled') {
                    if ($role === 'staff') {
                        return [
                            'allowed' => false, 
                            'reason' => 'Kỹ thuật viên không có quyền tự ý hủy lịch hẹn của khách hàng.'
                        ];
                    }
                    return ['allowed' => true, 'reason' => 'Hợp lệ'];
                }
                return [
                    'allowed' => false, 
                    'reason' => "Từ trạng thái 'pending' không thể chuyển trực tiếp sang '{$targetStatus}'."
                ];

            case 'confirmed':
                if ($targetStatus === 'in_progress') {
                    return ['allowed' => true, 'reason' => 'Hợp lệ'];
                }

                if ($targetStatus === 'no_show') {
                    // Kiểm tra quy tắc 30 phút
                    if ($appointment) {
                        $aptDate = $appointment['appointment_date'] ?? '';
                        $startTime = $appointment['start_time'] ?? '';
                        if (!empty($aptDate) && !empty($startTime)) {
                            $aptTimestamp = strtotime("{$aptDate} {$startTime}");
                            $now = $currentTime ?? time();
                            if ($aptTimestamp !== false && $now < ($aptTimestamp + 1800)) {
                                return [
                                    'allowed' => false, 
                                    'reason' => 'Chỉ được đánh dấu khách vắng mặt (No-show) sau giờ hẹn ít nhất 30 phút.'
                                ];
                            }
                        }
                    }
                    return ['allowed' => true, 'reason' => 'Hợp lệ'];
                }

                if ($targetStatus === 'cancelled') {
                    if ($role === 'staff') {
                        return [
                            'allowed' => false, 
                            'reason' => 'Kỹ thuật viên không có quyền hủy lịch hẹn đã xác nhận.'
                        ];
                    }
                    return ['allowed' => true, 'reason' => 'Hợp lệ'];
                }

                return [
                    'allowed' => false, 
                    'reason' => "Từ trạng thái 'confirmed' chỉ có thể chuyển sang 'in_progress', 'no_show' hoặc 'cancelled'."
                ];

            case 'in_progress':
                if ($targetStatus === 'completed') {
                    return ['allowed' => true, 'reason' => 'Hợp lệ'];
                }
                return [
                    'allowed' => false, 
                    'reason' => "Liệu trình đang diễn ra ('in_progress') chỉ có thể chuyển sang 'completed' (Hoàn thành)."
                ];

            default:
                return [
                    'allowed' => false, 
                    'reason' => "Trạng thái '{$currentStatus}' không hợp lệ trong hệ thống."
                ];
        }
    }

    /**
     * Bắt đầu phục vụ khách hàng (confirmed -> in_progress)
     * 
     * @param int $appointmentId ID lịch hẹn
     * @param int $employeeId ID nhân viên thực hiện (từ session)
     * @param string $role Vai trò người gọi
     * @return array
     */
    public function startAppointment(int $appointmentId, int $employeeId, string $role = 'staff'): array
    {
        $pdo = $this->db;
        $inTx = $pdo->inTransaction();
        if (!$inTx) {
            $pdo->beginTransaction();
        }

        try {
            // Khóa dòng pessimistic lock
            $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $appointmentId]);
            $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$appointment) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => 'Lịch hẹn không tồn tại.'];
            }

            // Chống IDOR: Chỉ nhân viên được phân công hoặc Admin
            if ($role !== 'admin' && (int) $appointment['employee_id'] !== $employeeId) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => 'Bạn không được phân công phụ trách lịch hẹn này.'];
            }

            // Kiểm tra trạng thái
            $check = $this->canTransition($appointment['status'], 'in_progress', $role, $appointment);
            if (!$check['allowed']) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => $check['reason']];
            }

            // Cập nhật trạng thái
            $updateStmt = $pdo->prepare("UPDATE appointments SET status = 'in_progress', updated_at = NOW() WHERE id = :id");
            $updateStmt->execute(['id' => $appointmentId]);

            if (!$inTx) {
                $pdo->commit();
            }

            return [
                'success' => true,
                'message' => 'Đã bắt đầu ca phục vụ cho lịch hẹn #' . $appointment['appointment_code'] . '.',
                'status'  => 'in_progress'
            ];
        } catch (Throwable $e) {
            if (!$inTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("[AppointmentWorkflowService::startAppointment] Lỗi: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống khi cập nhật trạng thái: ' . $e->getMessage()];
        }
    }

    /**
     * Hoàn thành ca phục vụ (in_progress -> completed)
     * 
     * @param int $appointmentId ID lịch hẹn
     * @param int $employeeId ID nhân viên thực hiện (từ session)
     * @param string $role Vai trò người gọi
     * @return array
     */
    public function completeAppointment(int $appointmentId, int $employeeId, string $role = 'staff'): array
    {
        $pdo = $this->db;
        $inTx = $pdo->inTransaction();
        if (!$inTx) {
            $pdo->beginTransaction();
        }

        try {
            // Khóa dòng pessimistic lock
            $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $appointmentId]);
            $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$appointment) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => 'Lịch hẹn không tồn tại.'];
            }

            // Chống IDOR
            if ($role !== 'admin' && (int) $appointment['employee_id'] !== $employeeId) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => 'Bạn không được phân công phụ trách lịch hẹn này.'];
            }

            // Kiểm tra trạng thái
            $check = $this->canTransition($appointment['status'], 'completed', $role, $appointment);
            if (!$check['allowed']) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => $check['reason']];
            }

            // Cập nhật trạng thái
            $updateStmt = $pdo->prepare("UPDATE appointments SET status = 'completed', updated_at = NOW() WHERE id = :id");
            $updateStmt->execute(['id' => $appointmentId]);

            if (!$inTx) {
                $pdo->commit();
            }

            if (!empty($appointment['user_id'])) {
                $notifService = new NotificationService();
                $notifService->notifyAppointmentEvent((int)$appointment['user_id'], $appointmentId, $appointment['appointment_code'], 'completed');
            }

            return [
                'success' => true,
                'message' => 'Đã hoàn thành ca phục vụ cho lịch hẹn #' . $appointment['appointment_code'] . '.',
                'status'  => 'completed'
            ];
        } catch (Throwable $e) {
            if (!$inTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("[AppointmentWorkflowService::completeAppointment] Lỗi: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống khi cập nhật trạng thái: ' . $e->getMessage()];
        }
    }

    /**
     * Đánh dấu khách vắng mặt (confirmed -> no_show)
     * Chỉ được phép khi đã trôi qua ít nhất 30 phút tính từ giờ hẹn
     * 
     * @param int $appointmentId ID lịch hẹn
     * @param int $employeeId ID nhân viên thực hiện (từ session)
     * @param string $role Vai trò người gọi
     * @param int|null $currentTime Mốc thời gian kiểm tra (timestamp)
     * @return array
     */
    public function markNoShow(int $appointmentId, int $employeeId, string $role = 'staff', ?int $currentTime = null): array
    {
        $pdo = $this->db;
        $inTx = $pdo->inTransaction();
        if (!$inTx) {
            $pdo->beginTransaction();
        }

        try {
            // Khóa dòng pessimistic lock
            $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $appointmentId]);
            $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$appointment) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => 'Lịch hẹn không tồn tại.'];
            }

            // Chống IDOR
            if ($role !== 'admin' && (int) $appointment['employee_id'] !== $employeeId) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => 'Bạn không được phân công phụ trách lịch hẹn này.'];
            }

            // Kiểm tra trạng thái và quy tắc 30 phút
            $check = $this->canTransition($appointment['status'], 'no_show', $role, $appointment, $currentTime);
            if (!$check['allowed']) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => $check['reason']];
            }

            // Cập nhật trạng thái
            $updateStmt = $pdo->prepare("UPDATE appointments SET status = 'no_show', updated_at = NOW() WHERE id = :id");
            $updateStmt->execute(['id' => $appointmentId]);

            if (!$inTx) {
                $pdo->commit();
            }

            return [
                'success' => true,
                'message' => 'Đã ghi nhận khách vắng mặt (No-show) cho lịch hẹn #' . $appointment['appointment_code'] . '.',
                'status'  => 'no_show'
            ];
        } catch (Throwable $e) {
            if (!$inTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("[AppointmentWorkflowService::markNoShow] Lỗi: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống khi cập nhật trạng thái: ' . $e->getMessage()];
        }
    }

    /**
     * Xác nhận lịch hẹn (pending -> confirmed)
     * Yêu cầu quyền Quản trị viên / Lễ tân theo SRS RBAC
     * 
     * @param int $appointmentId ID lịch hẹn
     * @param int $userId ID tài khoản người thao tác
     * @param string $role Vai trò
     * @return array
     */
    public function confirmAppointment(int $appointmentId, int $userId, string $role = 'staff'): array
    {
        $role = strtolower(trim($role));
        if ($role !== 'admin') {
            return [
                'success' => false, 
                'message' => 'Chỉ Quản trị viên/Lễ tân mới có quyền xác nhận lịch hẹn (Pending -> Confirmed) theo quy định RBAC.'
            ];
        }

        $pdo = $this->db;
        $inTx = $pdo->inTransaction();
        if (!$inTx) {
            $pdo->beginTransaction();
        }

        try {
            $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $appointmentId]);
            $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$appointment) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => 'Lịch hẹn không tồn tại.'];
            }

            $check = $this->canTransition($appointment['status'], 'confirmed', $role, $appointment);
            if (!$check['allowed']) {
                if (!$inTx) $pdo->rollBack();
                return ['success' => false, 'message' => $check['reason']];
            }

            $updateStmt = $pdo->prepare("UPDATE appointments SET status = 'confirmed', updated_at = NOW() WHERE id = :id");
            $updateStmt->execute(['id' => $appointmentId]);

            if (!$inTx) {
                $pdo->commit();
            }

            if (!empty($appointment['user_id'])) {
                $notifService = new NotificationService();
                $notifService->notifyAppointmentEvent((int)$appointment['user_id'], $appointmentId, $appointment['appointment_code'], 'confirmed');
            }

            return [
                'success' => true,
                'message' => 'Đã xác nhận lịch hẹn #' . $appointment['appointment_code'] . '.',
                'status'  => 'confirmed'
            ];
        } catch (Throwable $e) {
            if (!$inTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("[AppointmentWorkflowService::confirmAppointment] Lỗi: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống khi xác nhận lịch hẹn: ' . $e->getMessage()];
        }
    }

    /**
     * Lấy danh sách các thao tác khả dụng cho một lịch hẹn dựa trên vai trò
     *
     * @param array $appointment Bản ghi lịch hẹn
     * @param string $role Vai trò (staff, admin)
     * @param int|null $currentTime Thời điểm hiện tại
     * @return array Danh sách các action: ['action' => string, 'label' => string, 'class' => string]
     */
    public function getAvailableActions(array $appointment, string $role = 'staff', ?int $currentTime = null): array
    {
        $actions = [];
        $status = $appointment['status'] ?? '';

        if ($status === 'confirmed') {
            $actions[] = [
                'action' => 'start',
                'label'  => 'Bắt đầu phục vụ',
                'class'  => 'btn-primary',
                'icon'   => 'play'
            ];

            // Kiểm tra xem đã qua 30 phút chưa
            $aptDate = $appointment['appointment_date'] ?? '';
            $startTime = $appointment['start_time'] ?? '';
            $aptTimestamp = strtotime("{$aptDate} {$startTime}");
            $now = $currentTime ?? time();

            if ($aptTimestamp !== false && $now >= ($aptTimestamp + 1800)) {
                $actions[] = [
                    'action' => 'no_show',
                    'label'  => 'Khách vắng mặt (No-show)',
                    'class'  => 'btn-outline',
                    'icon'   => 'user-x'
                ];
            }
        } elseif ($status === 'in_progress') {
            $actions[] = [
                'action' => 'complete',
                'label'  => 'Hoàn thành ca phục vụ',
                'class'  => 'btn-success',
                'icon'   => 'check-circle'
            ];
        }

        return $actions;
    }
}
