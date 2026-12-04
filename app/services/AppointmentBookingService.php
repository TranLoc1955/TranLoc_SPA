<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Appointment;
use App\Models\AppointmentService as AppointmentServiceModel;
use App\Models\Employee;
use App\Models\User;
use App\Services\NotificationService;

/**
 * Service AppointmentBookingService - Xử lý tạo lịch hẹn, kiểm soát Transaction, Concurrency & Hủy lịch
 */
class AppointmentBookingService
{
    protected Appointment $appointmentModel;
    protected AppointmentServiceModel $appointmentServiceModel;
    protected Employee $employeeModel;
    protected User $userModel;
    protected AppointmentAvailabilityService $availabilityService;

    public function __construct()
    {
        $this->appointmentModel = new Appointment();
        $this->appointmentServiceModel = new AppointmentServiceModel();
        $this->employeeModel = new Employee();
        $this->userModel = new User();
        $this->availabilityService = new AppointmentAvailabilityService();
    }

    /**
     * Xác thực và tạo mới lịch hẹn Spa (Transaction & Concurrency Pessimistic Lock)
     */
    public function createAppointment(array $data, int $userId): array
    {
        // 1. Kiểm tra tài khoản khách hàng
        $user = $this->userModel->findById($userId);
        if (!$user || $user['status'] !== 'active') {
            return [
                'success' => false,
                'message' => 'Tài khoản khách hàng không hợp lệ hoặc đã bị khóa.'
            ];
        }

        // 2. Validate thông tin liên hệ và ngày giờ
        $validation = $this->validateBookingInput($data);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'message' => $validation['message'],
                'errors'  => $validation['errors']
            ];
        }

        $date = $data['appointment_date'];
        $startTime = $data['start_time'];
        if (strlen($startTime) === 5) {
            $startTime .= ':00';
        }

        // 3. Truy vấn lại dịch vụ từ CSDL (Chống tin tưởng dữ liệu Frontend)
        $serviceIds = is_array($data['service_ids'] ?? null) ? $data['service_ids'] : explode(',', (string)($data['service_ids'] ?? ''));
        $srvVal = $this->availabilityService->validateAndFetchServices($serviceIds);
        if (!$srvVal['valid']) {
            return [
                'success' => false,
                'message' => $srvVal['message']
            ];
        }

        $totalDuration = $srvVal['total_duration'];
        $bufferMinutes = $srvVal['buffer_minutes']; // 15 phút
        $totalRequiredDuration = $srvVal['total_required_duration'];
        $subtotal = $srvVal['subtotal'];
        $totalPrice = $subtotal; // Chưa áp dụng voucher ở Prompt này

        // Tính giờ kết thúc dự kiến (Bao gồm thời lượng dịch vụ + 15 phút buffer theo thiết kế schema)
        $startTs = strtotime("{$date} {$startTime}");
        $endTs = $startTs + ($totalRequiredDuration * 60);
        $endTime = date('H:i:s', $endTs);

        // 4. Xác định nhân viên phụ trách
        $empChoice = $data['employee_id'] ?? 'auto';
        $employeeId = null;

        if ($empChoice === 'auto' || empty($empChoice)) {
            // Tự động phân bổ nhân viên tối ưu nhất
            $assignedEmp = $this->availabilityService->autoAssignEmployee($date, $startTime, $totalRequiredDuration, $serviceIds);
            if (!$assignedEmp) {
                return [
                    'success' => false,
                    'message' => 'Rất tiếc, tại khung giờ này không còn kỹ thuật viên nào sẵn sàng phục vụ toàn bộ liệu trình của quý khách. Vui lòng chọn khung giờ khác.'
                ];
            }
            $employeeId = (int) $assignedEmp['id'];
        } else {
            $employeeId = (int) $empChoice;
            // Kiểm tra KTV có đủ điều kiện phục vụ tất cả dịch vụ không
            if (!$this->availabilityService->isEmployeeQualified($employeeId, $serviceIds)) {
                return [
                    'success' => false,
                    'message' => 'Chuyên viên được chọn không đảm nhận đầy đủ các dịch vụ quý khách đã chọn.'
                ];
            }
        }

        // 5. THỰC THI TRANSACTION VÀ KHÓA CHỐNG DOUBLE BOOKING (Pessimistic Locking)
        $db = Database::getInstance();
        $inTransaction = $db->inTransaction();
        if (!$inTransaction) {
            $db->beginTransaction();
        }

        try {
            // KHÓA BẢN GHI NHÂN VIÊN (ROW-LEVEL LOCK EXCLUSIVE):
            // SELECT id FROM employees WHERE id = :id FOR UPDATE
            // Cơ chế này buộc các request đặt lịch cùng nhân viên phải xếp hàng tuần tự,
            // ngăn chặn triệt để race condition khi 2 khách hàng bấm xác nhận cùng một mili-giây.
            $lockStmt = $db->prepare("SELECT id FROM employees WHERE id = :id FOR UPDATE");
            $lockStmt->execute(['id' => $employeeId]);

            // Kiểm tra xung đột cuộc hẹn trong khoảng [startTime, endTime]
            $conflicts = $this->appointmentModel->getConflictingAppointments($employeeId, $date, $startTime, $endTime);
            if (!empty($conflicts)) {
                if (!$inTransaction && $db->inTransaction()) {
                    $db->rollBack();
                }
                return [
                    'success'    => false,
                    'error_code' => 'SLOT_TAKEN',
                    'message'    => 'Rất tiếc, khung giờ này vừa có khách hàng khác đặt trước. Quý khách vui lòng chọn một khung giờ khác.'
                ];
            }

            // Sinh mã cuộc hẹn định dạng duy nhất: BK-YYYYMMDD-XXXX
            $appointmentCode = $this->generateAppointmentCode();

            // Khởi tạo bản ghi appointments
            $paymentMethod = in_array($data['payment_method'] ?? '', ['COD', 'bank_transfer'], true) ? $data['payment_method'] : 'COD';
            $appointmentId = $this->appointmentModel->create([
                'appointment_code' => $appointmentCode,
                'user_id'          => $userId,
                'employee_id'      => $employeeId,
                'customer_name'    => trim($data['customer_name']),
                'customer_phone'   => trim($data['customer_phone']),
                'customer_email'   => !empty($data['customer_email']) ? trim($data['customer_email']) : $user['email'],
                'appointment_date' => $date,
                'start_time'       => $startTime,
                'end_time'         => $endTime,
                'total_duration'   => $totalDuration,
                'buffer_minutes'   => $bufferMinutes,
                'subtotal'         => $subtotal,
                'discount_amount'  => 0.00,
                'total_price'      => $totalPrice,
                'payment_method'   => $paymentMethod,
                'payment_status'   => 'unpaid',
                'status'           => 'pending', // Mặc định chờ Spa xác nhận theo SRS
                'health_notes'     => !empty($data['health_notes']) ? trim($data['health_notes']) : (!empty($data['customer_note']) ? trim($data['customer_note']) : null)
            ]);

            // Lưu danh sách dịch vụ kèm Snapshot vào appointment_services
            $this->appointmentServiceModel->createBatch($appointmentId, $srvVal['services']);

            if (!$inTransaction) {
                $db->commit();
            }

            if ($userId > 0) {
                $notifService = new NotificationService();
                $notifService->notifyAppointmentEvent($userId, $appointmentId, $appointmentCode, 'pending');
            }

            $assignedEmpObj = $this->employeeModel->findById($employeeId);

            return [
                'success'          => true,
                'appointment_id'   => $appointmentId,
                'appointment_code' => $appointmentCode,
                'appointment'      => [
                    'id'               => $appointmentId,
                    'appointment_code' => $appointmentCode,
                    'date'             => $date,
                    'start_time'       => substr($startTime, 0, 5),
                    'end_time'         => substr($endTime, 0, 5),
                    'total_duration'   => $totalDuration,
                    'total_price'      => $totalPrice,
                    'employee_name'    => $assignedEmpObj['full_name'] ?? 'Chuyên viên Spa',
                    'customer_name'    => trim($data['customer_name']),
                    'status'           => 'pending'
                ],
                'message'          => "Đặt lịch hẹn thành công! Mã cuộc hẹn của quý khách là [{$appointmentCode}]."
            ];
        } catch (\Throwable $e) {
            if (!$inTransaction && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("[AppointmentBookingService::createAppointment] Lỗi: " . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Lỗi hệ thống trong quá trình khởi tạo lịch hẹn: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Khách hàng hủy cuộc hẹn (Tuân thủ nghiêm ngặt quy tắc trước 2 giờ & chống IDOR)
     */
    public function cancelAppointment(int $appointmentId, int $userId, string $reason = 'Khách hàng tự hủy trên website'): array
    {
        $appointment = $this->appointmentModel->findById($appointmentId);
        if (!$appointment) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy thông tin cuộc hẹn trong hệ thống.'
            ];
        }

        // 1. Kiểm tra quyền sở hữu (Bảo mật chống IDOR)
        if ((int) $appointment['user_id'] !== $userId) {
            return [
                'success' => false,
                'message' => 'Bạn không có quyền thao tác trên cuộc hẹn của khách hàng khác.'
            ];
        }

        // 2. Kiểm tra trạng thái cho phép hủy
        if (!in_array($appointment['status'], ['pending', 'confirmed'], true)) {
            $statusLabel = match($appointment['status']) {
                'completed'   => 'đã hoàn thành',
                'cancelled'   => 'đã bị hủy trước đó',
                'in_progress' => 'đang diễn ra',
                'no_show'     => 'đã được ghi nhận vắng mặt',
                default       => $appointment['status']
            };
            return [
                'success' => false,
                'message' => "Không thể hủy cuộc hẹn ở trạng thái {$statusLabel}."
            ];
        }

        // 3. Quy tắc thời gian: Khách hàng chỉ được hủy trước giờ bắt đầu ít nhất 2 tiếng (2 * 3600 giây)
        $apptFullTime = strtotime("{$appointment['appointment_date']} {$appointment['start_time']}");
        $now = time();
        $diffSeconds = $apptFullTime - $now;

        if ($diffSeconds < (2 * 3600)) {
            return [
                'success' => false,
                'message' => 'Theo quy định của ' . config('app.name', 'TranLoc SPA') . ', quý khách chỉ được hủy lịch hẹn trực tuyến trước giờ bắt đầu ít nhất 2 tiếng. Hiện tại đã quá hạn hủy online, quý khách vui lòng liên hệ trực tiếp Hotline ' . config('app.hotline', '0778591167') . ' để được hỗ trợ kịp thời.'
            ];
        }

        // 4. Cập nhật trạng thái sang 'cancelled'
        $ok = $this->appointmentModel->cancel($appointmentId, $reason);

        if ($ok) {
            $notifService = new NotificationService();
            $notifService->notifyAppointmentEvent($userId, $appointmentId, $appointment['appointment_code'], 'cancelled');

            return [
                'success' => true,
                'message' => "Cuộc hẹn [{$appointment['appointment_code']}] đã được hủy bỏ thành công."
            ];
        }

        return [
            'success' => false,
            'message' => 'Không thể cập nhật trạng thái hủy cuộc hẹn.'
        ];
    }

    /**
     * Tự động sinh mã lịch hẹn định dạng: BK-YYYYMMDD-XXXX
     */
    protected function generateAppointmentCode(): string
    {
        $dateStr = date('Ymd');
        for ($i = 0; $i < 100; $i++) {
            $code = 'BK-' . $dateStr . '-' . strtoupper(substr(uniqid(), -4));
            if (!$this->appointmentModel->codeExists($code)) {
                return $code;
            }
        }
        return 'BK-' . $dateStr . '-' . rand(1000, 9999);
    }

    /**
     * Validate dữ liệu đầu vào cho bước đặt lịch
     */
    public function validateBookingInput(array $data): array
    {
        $errors = [];

        // Họ tên
        $name = trim($data['customer_name'] ?? '');
        if ($name === '') {
            $errors['customer_name'] = 'Vui lòng nhập họ và tên của quý khách.';
        } elseif (mb_strlen($name, 'UTF-8') < 2 || mb_strlen($name, 'UTF-8') > 100) {
            $errors['customer_name'] = 'Họ và tên phải từ 2 đến 100 ký tự.';
        }

        // Số điện thoại
        $phone = trim($data['customer_phone'] ?? '');
        if ($phone === '') {
            $errors['customer_phone'] = 'Vui lòng nhập số điện thoại để Spa liên hệ.';
        } elseif (!preg_match('/^(0[3|5|7|8|9])+([0-9]{8})$/', $phone)) {
            $errors['customer_phone'] = 'Số điện thoại không hợp lệ (gồm 10 số bắt đầu bằng 03, 05, 07, 08, 09).';
        }

        // Ngày hẹn
        $date = trim($data['appointment_date'] ?? '');
        if ($date === '') {
            $errors['appointment_date'] = 'Vui lòng chọn ngày trải nghiệm dịch vụ.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $errors['appointment_date'] = 'Định dạng ngày không hợp lệ.';
        } elseif ($date < date('Y-m-d')) {
            $errors['appointment_date'] = 'Không thể đặt lịch vào một ngày trong quá khứ.';
        }

        // Giờ bắt đầu
        $time = trim($data['start_time'] ?? '');
        if ($time === '') {
            $errors['start_time'] = 'Vui lòng chọn khung giờ bắt đầu.';
        } elseif (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time)) {
            $errors['start_time'] = 'Định dạng khung giờ không hợp lệ.';
        }

        return [
            'valid'   => empty($errors),
            'message' => empty($errors) ? '' : 'Thông tin đặt lịch chưa hợp lệ. Vui lòng kiểm tra lại.',
            'errors'  => $errors
        ];
    }
}
