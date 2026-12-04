<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeTimeOff;

/**
 * Service TimeOffService - Quản lý nghiệp vụ Đơn nghỉ phép & Cảnh báo xung đột lịch hẹn
 */
class TimeOffService
{
    protected Employee $employeeModel;
    protected EmployeeTimeOff $timeOffModel;

    public function __construct()
    {
        $this->employeeModel = new Employee();
        $this->timeOffModel = new EmployeeTimeOff();
    }

    /**
     * Tạo đơn nghỉ phép mới kèm kiểm tra trùng lặp và cảnh báo xung đột lịch hẹn
     */
    public function create(array $data, ?int $adminUserId = null): array
    {
        $errors = $this->validateDates($data);

        $employeeId = (int) ($data['employee_id'] ?? 0);
        $employee = $this->employeeModel->findById($employeeId);
        if (!$employee) {
            $errors['employee_id'] = 'Nhân viên không tồn tại trong hệ thống.';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Dữ liệu ngày nghỉ không hợp lệ. Vui lòng kiểm tra lại.',
                'errors'  => $errors
            ];
        }

        $startDate = $data['start_date'];
        $endDate = $data['end_date'];

        // Kiểm tra khoảng ngày nghỉ bị trùng với đơn nghỉ khác của cùng nhân viên
        if ($this->timeOffModel->hasOverlappingTimeOff($employeeId, $startDate, $endDate)) {
            return [
                'success' => false,
                'message' => "Nhân viên [{$employee['full_name']}] đã có khoảng thời gian nghỉ phép trùng lặp trong hệ thống.",
                'errors'  => ['start_date' => 'Khoảng ngày nghỉ này đã trùng với một đơn nghỉ khác của nhân viên.']
            ];
        }

        // KIỂM TRA XUNG ĐỘT LỊCH HẸN ĐÃ XÁC NHẬN TRONG QUÁ KHỨ/TƯƠNG LAI
        $conflicts = $this->timeOffModel->getConflictingAppointments($employeeId, $startDate, $endDate);
        $hasConflictWarning = !empty($conflicts);

        // Lưu đơn ngày nghỉ vào CSDL (Mặc định approved nếu do Admin tạo)
        $status = in_array($data['status'] ?? '', ['pending', 'approved', 'rejected'], true) ? $data['status'] : 'approved';
        $newId = $this->timeOffModel->create([
            'employee_id' => $employeeId,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'reason'      => trim($data['reason'] ?? ''),
            'status'      => $status,
            'approved_by' => $adminUserId
        ]);

        $message = "Đã tạo thành công ngày nghỉ từ " . format_date($startDate) . " đến " . format_date($endDate) . " cho nhân viên [{$employee['full_name']}].";
        $warningMessage = null;

        if ($hasConflictWarning) {
            $conflictCount = count($conflicts);
            $warningMessage = "⚠️ CẢNH BÁO: Nhân viên đang có {$conflictCount} cuộc hẹn đã xác nhận trong khoảng thời gian nghỉ này! Vui lòng vào phân hệ Quản lý Lịch hẹn để điều phối nhân viên khác thay thế.";
        }

        return [
            'success'                  => true,
            'id'                       => $newId,
            'message'                  => $message,
            'has_conflict_warning'     => $hasConflictWarning,
            'warning_message'          => $warningMessage,
            'conflicting_appointments' => $conflicts
        ];
    }

    /**
     * Cập nhật thông tin ngày nghỉ
     */
    public function update(int $id, array $data, ?int $adminUserId = null): array
    {
        $timeOff = $this->timeOffModel->findById($id);
        if (!$timeOff) {
            return ['success' => false, 'message' => 'Không tìm thấy thông tin ngày nghỉ.'];
        }

        $errors = $this->validateDates($data);
        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Dữ liệu ngày nghỉ không hợp lệ.',
                'errors'  => $errors
            ];
        }

        $employeeId = (int) $timeOff['employee_id'];
        $startDate = $data['start_date'];
        $endDate = $data['end_date'];

        // Kiểm tra trùng lặp trừ bản ghi hiện tại
        if ($this->timeOffModel->hasOverlappingTimeOff($employeeId, $startDate, $endDate, $id)) {
            return [
                'success' => false,
                'message' => 'Khoảng ngày nghỉ này trùng lặp với một đơn nghỉ khác của nhân viên.',
                'errors'  => ['start_date' => 'Khoảng ngày nghỉ bị trùng lặp.']
            ];
        }

        // Kiểm tra xung đột lịch hẹn
        $conflicts = $this->timeOffModel->getConflictingAppointments($employeeId, $startDate, $endDate);
        $hasConflictWarning = !empty($conflicts);

        $this->timeOffModel->update($id, [
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'reason'      => trim($data['reason'] ?? ''),
            'status'      => $data['status'] ?? $timeOff['status'],
            'approved_by' => $adminUserId ?? $timeOff['approved_by']
        ]);

        $warningMessage = null;
        if ($hasConflictWarning) {
            $conflictCount = count($conflicts);
            $warningMessage = "⚠️ CẢNH BÁO: Sau khi dời lịch nghỉ, nhân viên có {$conflictCount} cuộc hẹn bị trùng! Vui lòng kiểm tra và phân bổ lại nhân viên cho các cuộc hẹn này.";
        }

        return [
            'success'                  => true,
            'message'                  => 'Đã cập nhật thông tin ngày nghỉ thành công.',
            'has_conflict_warning'     => $hasConflictWarning,
            'warning_message'          => $warningMessage,
            'conflicting_appointments' => $conflicts
        ];
    }

    /**
     * Hủy bỏ / từ chối ngày nghỉ
     */
    public function cancel(int $id, ?int $adminUserId = null): array
    {
        $timeOff = $this->timeOffModel->findById($id);
        if (!$timeOff) {
            return ['success' => false, 'message' => 'Không tìm thấy ngày nghỉ trong hệ thống.'];
        }

        $this->timeOffModel->updateStatus($id, 'rejected', $adminUserId);

        return [
            'success' => true,
            'message' => "Đã hủy bỏ ngày nghỉ của nhân viên [{$timeOff['employee_name']}]."
        ];
    }

    /**
     * Kiểm tra tính hợp lệ của khoảng ngày
     */
    protected function validateDates(array $data): array
    {
        $errors = [];

        $startDate = trim($data['start_date'] ?? '');
        $endDate = trim($data['end_date'] ?? '');

        if ($startDate === '') {
            $errors['start_date'] = 'Vui lòng chọn ngày bắt đầu nghỉ.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $errors['start_date'] = 'Ngày bắt đầu không đúng định dạng (YYYY-MM-DD).';
        }

        if ($endDate === '') {
            $errors['end_date'] = 'Vui lòng chọn ngày kết thúc nghỉ.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $errors['end_date'] = 'Ngày kết thúc không đúng định dạng (YYYY-MM-DD).';
        }

        if (empty($errors)) {
            if ($endDate < $startDate) {
                $errors['end_date'] = 'Ngày kết thúc nghỉ không được trước ngày bắt đầu.';
            }
        }

        return $errors;
    }
}
