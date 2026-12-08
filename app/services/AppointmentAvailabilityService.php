<?php

namespace App\Services;

use App\Models\Service;
use App\Models\Employee;
use App\Models\EmployeeService as EmployeeServiceModel;
use App\Models\EmployeeSchedule;
use App\Models\EmployeeTimeOff;
use App\Models\Appointment;

/**
 * Service AppointmentAvailabilityService - Kiểm tra chuyên môn, lịch ca tuần, ngày nghỉ và tính toán khung giờ trống
 */
class AppointmentAvailabilityService
{
    protected Service $serviceModel;
    protected Employee $employeeModel;
    protected EmployeeServiceModel $employeeServiceModel;
    protected EmployeeSchedule $scheduleModel;
    protected EmployeeTimeOff $timeOffModel;
    protected Appointment $appointmentModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
        $this->employeeModel = new Employee();
        $this->employeeServiceModel = new EmployeeServiceModel();
        $this->scheduleModel = new EmployeeSchedule();
        $this->timeOffModel = new EmployeeTimeOff();
        $this->appointmentModel = new Appointment();
    }

    /**
     * Xác thực và truy vấn lại danh sách dịch vụ từ CSDL (Chống tin tưởng dữ liệu client)
     */
    public function validateAndFetchServices(array $serviceIds): array
    {
        $cleanIds = array_unique(array_filter(array_map('intval', $serviceIds)));
        if (empty($cleanIds)) {
            return [
                'valid'   => false,
                'message' => 'Vui lòng chọn ít nhất 01 dịch vụ Spa.'
            ];
        }

        $services = [];
        $totalDuration = 0;
        $subtotal = 0.0;

        foreach ($cleanIds as $id) {
            $srv = $this->serviceModel->findById($id);
            if (!$srv || $srv['status'] !== 'active') {
                return [
                    'valid'   => false,
                    'message' => "Dịch vụ [ID #{$id}] không tồn tại hoặc đã tạm ngừng phục vụ."
                ];
            }
            $services[] = $srv;
            $totalDuration += (int) $srv['duration_minutes'];
            $subtotal += (float) $srv['price'];
        }

        $bufferMinutes = 15;
        $totalRequiredDuration = $totalDuration + $bufferMinutes;

        return [
            'valid'                   => true,
            'services'                => $services,
            'service_count'           => count($services),
            'total_duration'          => $totalDuration,
            'buffer_minutes'          => $bufferMinutes,
            'total_required_duration' => $totalRequiredDuration,
            'subtotal'                => $subtotal
        ];
    }

    /**
     * Lấy danh sách nhân viên KTV đủ điều kiện thực hiện TẤT CẢ dịch vụ đã chọn
     */
    public function getQualifiedEmployees(array $serviceIds): array
    {
        $cleanIds = array_unique(array_filter(array_map('intval', $serviceIds)));
        if (empty($cleanIds)) {
            return [];
        }

        $allActive = $this->employeeModel->getAllActive();
        $qualified = [];

        foreach ($allActive as $emp) {
            $empSrvIds = $this->employeeServiceModel->getServiceIdsByEmployee((int) $emp['id']);
            // Kiểm tra xem empSrvIds có chứa tất cả cleanIds không
            $diff = array_diff($cleanIds, $empSrvIds);
            if (empty($diff)) {
                $qualified[] = $emp;
            }
        }

        return $qualified;
    }

    /**
     * Kiểm tra một nhân viên cụ thể có đủ chuyên môn thực hiện tất cả dịch vụ hay không
     */
    public function isEmployeeQualified(int $employeeId, array $serviceIds): bool
    {
        $employee = $this->employeeModel->findById($employeeId);
        if (!$employee || $employee['status'] !== 'active') {
            return false;
        }

        $cleanIds = array_unique(array_filter(array_map('intval', $serviceIds)));
        $empSrvIds = $this->employeeServiceModel->getServiceIdsByEmployee($employeeId);
        $diff = array_diff($cleanIds, $empSrvIds);

        return empty($diff);
    }

    /**
     * Tính toán các khung giờ trống của một nhân viên cụ thể trên ngày chỉ định
     */
    public function getAvailableSlotsForEmployee(int $employeeId, string $date, int $totalRequiredDuration): array
    {
        // 1. Kiểm tra ngày hợp lệ (YYYY-MM-DD và không trong quá khứ)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return [];
        }
        $today = date('Y-m-d');
        if ($date < $today) {
            return [];
        }

        // 2. Lấy ca làm việc theo ngày trong tuần (1: Thứ Hai -> 7: Chủ Nhật)
        $dayOfWeek = (int) date('N', strtotime($date));
        $schedule = $this->scheduleModel->getByEmployeeAndDay($employeeId, $dayOfWeek);
        if (!$schedule || !(bool) $schedule['is_working']) {
            return []; // Ngày nghỉ tuần cố định
        }

        // 3. Kiểm tra ngày nghỉ phép đã được duyệt
        $onLeave = $this->timeOffModel->hasOverlappingTimeOff($employeeId, $date, $date);
        if ($onLeave) {
            return []; // Đang trong ngày nghỉ phép
        }

        // 4. Lấy khung giờ ca trực
        $shiftStart = $schedule['start_time'];
        $shiftEnd = $schedule['end_time'];

        $shiftStartTs = strtotime("{$date} {$shiftStart}");
        $shiftEndTs = strtotime("{$date} {$shiftEnd}");

        // 5. Lấy danh sách các cuộc hẹn đã có trong ngày của nhân viên (loại trừ cancelled)
        $existingAppts = $this->appointmentModel->getConflictingAppointments(
            $employeeId,
            $date,
            '00:00:00',
            '23:59:59'
        );

        // 6. Quét các khung giờ candidate theo bước 30 phút
        $slots = [];
        $slotStepSeconds = 30 * 60; // 30 phút mỗi slot bắt đầu
        $nowTs = time();

        for ($currTs = $shiftStartTs; ; $currTs += $slotStepSeconds) {
            $slotEndTs = $currTs + ($totalRequiredDuration * 60);

            // Nếu vượt quá giờ kết thúc ca làm của nhân viên
            if ($slotEndTs > $shiftEndTs) {
                break;
            }

            // Nếu là ngày hôm nay: giờ bắt đầu phải cách thời điểm hiện tại ít nhất 30 phút
            if ($date === $today && $currTs <= ($nowTs + 30 * 60)) {
                continue;
            }

            $slotStartStr = date('H:i:s', $currTs);
            $slotEndStr = date('H:i:s', $slotEndTs);

            // Kiểm tra xung đột với bất kỳ cuộc hẹn hiện có nào
            // Xung đột: slotStart < existingEnd AND slotEnd > existingStart
            $hasConflict = false;
            foreach ($existingAppts as $appt) {
                if ($slotStartStr < $appt['end_time'] && $slotEndStr > $appt['start_time']) {
                    $hasConflict = true;
                    break;
                }
            }

            $serviceDuration = $totalRequiredDuration - 15;
            $serviceEndTs = $currTs + ($serviceDuration * 60);

            $slots[] = [
                'time'         => substr($slotStartStr, 0, 5), // '09:00'
                'start_time'   => substr($slotStartStr, 0, 5), // '09:00'
                'end_time'     => substr($slotEndStr, 0, 5),   // '10:15' (kèm 15m buffer)
                'service_end'  => date('H:i', $serviceEndTs),  // '10:00' (hết giờ dịch vụ)
                'employee_id'  => $employeeId,
                'available'    => !$hasConflict
            ];
        }

        return $slots;
    }

    /**
     * Lấy danh sách khung giờ trống (Hỗ trợ cả chế độ chọn KTV cụ thể và Tự động phân bổ)
     */
    public function getAvailableSlots(string $date, array $serviceIds, $employeeId = 'auto'): array
    {
        $srvVal = $this->validateAndFetchServices($serviceIds);
        if (!$srvVal['valid']) {
            return [
                'success' => false,
                'message' => $srvVal['message'],
                'slots'   => []
            ];
        }

        $totalReqDuration = $srvVal['total_required_duration'];

        // Trường hợp 1: Khách chọn nhân viên cụ thể
        if ($employeeId !== 'auto' && is_numeric($employeeId) && (int) $employeeId > 0) {
            $empId = (int) $employeeId;
            if (!$this->isEmployeeQualified($empId, $serviceIds)) {
                return [
                    'success' => false,
                    'message' => 'Nhân viên được chọn không đảm nhận đầy đủ các dịch vụ quý khách đã chọn.',
                    'slots'   => []
                ];
            }

            $slots = $this->getAvailableSlotsForEmployee($empId, $date, $totalReqDuration);
            return [
                'success'                 => true,
                'mode'                    => 'manual',
                'employee_id'             => $empId,
                'date'                    => $date,
                'total_duration'          => $srvVal['total_duration'],
                'buffer_minutes'          => $srvVal['buffer_minutes'],
                'total_required_duration' => $totalReqDuration,
                'slots'                   => $slots
            ];
        }

        // Trường hợp 2: Tự động phân bổ nhân viên (Auto-Assign Mode)
        $qualifiedEmployees = $this->getQualifiedEmployees($serviceIds);
        if (empty($qualifiedEmployees)) {
            return [
                'success' => false,
                'message' => 'Hiện tại chưa có nhân viên nào đủ điều kiện thực hiện trọn gói các dịch vụ đã chọn.',
                'slots'   => []
            ];
        }

        // Gom các khung giờ trống từ tất cả nhân viên đủ chuyên môn
        $aggregatedSlots = [];
        foreach ($qualifiedEmployees as $emp) {
            $empId = (int) $emp['id'];
            $empSlots = $this->getAvailableSlotsForEmployee($empId, $date, $totalReqDuration);

            foreach ($empSlots as $s) {
                $timeKey = $s['start_time'];
                if (!isset($aggregatedSlots[$timeKey])) {
                    $aggregatedSlots[$timeKey] = [
                        'time'                 => $s['start_time'],
                        'start_time'           => $s['start_time'],
                        'end_time'             => $s['end_time'],
                        'service_end'          => $s['service_end'],
                        'available_candidates' => []
                    ];
                }
                if (!empty($s['available'])) {
                    $aggregatedSlots[$timeKey]['available_candidates'][] = $empId;
                }
            }
        }

        // Sắp xếp các slot theo thời gian tăng dần
        ksort($aggregatedSlots);

        // Với mỗi slot, gắn KTV tối ưu nhất (Người có ít lịch hẹn nhất trong ngày)
        $finalSlots = [];
        foreach ($aggregatedSlots as $timeKey => $slotInfo) {
            $hasCandidate = !empty($slotInfo['available_candidates']);
            $bestEmpId = $hasCandidate ? $this->pickBestEmployeeForSlot($date, $slotInfo['available_candidates']) : null;
            $finalSlots[] = [
                'time'         => $slotInfo['start_time'],
                'start_time'   => $slotInfo['start_time'],
                'end_time'     => $slotInfo['end_time'],
                'service_end'  => $slotInfo['service_end'],
                'employee_id'  => $bestEmpId,
                'available'    => $hasCandidate
            ];
        }

        return [
            'success'                 => true,
            'mode'                    => 'auto',
            'date'                    => $date,
            'total_duration'          => $srvVal['total_duration'],
            'buffer_minutes'          => $srvVal['buffer_minutes'],
            'total_required_duration' => $totalReqDuration,
            'slots'                   => $finalSlots
        ];
    }

    /**
     * Chọn KTV tối ưu nhất trong danh sách candidate tại một khung giờ
     * Tiêu chí ưu tiên: Nhân viên có số cuộc hẹn ít nhất trong ngày, tie-breaker: Đánh giá cao nhất
     */
    protected function pickBestEmployeeForSlot(string $date, array $candidateEmpIds): int
    {
        $bestId = $candidateEmpIds[0];
        $minCount = 9999;
        $maxRating = -1.0;

        foreach ($candidateEmpIds as $empId) {
            $count = $this->appointmentModel->getAppointmentsCountForEmployeeOnDate($empId, $date);
            $emp = $this->employeeModel->findById($empId);
            $rating = (float) ($emp['rating'] ?? 5.0);

            if ($count < $minCount || ($count === $minCount && $rating > $maxRating)) {
                $minCount = $count;
                $maxRating = $rating;
                $bestId = $empId;
            }
        }

        return $bestId;
    }

    /**
     * Tự động gán nhân viên khả dụng cho một khung giờ cụ thể
     */
    public function autoAssignEmployee(string $date, string $startTime, int $totalRequiredDuration, array $serviceIds): ?array
    {
        $qualified = $this->getQualifiedEmployees($serviceIds);
        if (empty($qualified)) {
            return null;
        }

        $endTimeStr = date('H:i:s', strtotime("{$date} {$startTime}") + ($totalRequiredDuration * 60));
        $availableCandidates = [];

        foreach ($qualified as $emp) {
            $empId = (int) $emp['id'];
            // Kiểm tra xem slot này có nằm trong danh sách slot trống của KTV không
            $slots = $this->getAvailableSlotsForEmployee($empId, $date, $totalRequiredDuration);
            $formattedStart = substr($startTime, 0, 5);

            foreach ($slots as $s) {
                if ($s['start_time'] === $formattedStart && !empty($s['available'])) {
                    $availableCandidates[] = $emp;
                    break;
                }
            }
        }

        if (empty($availableCandidates)) {
            return null;
        }

        // Chọn người có ít lịch hẹn nhất trong ngày
        $bestEmp = $availableCandidates[0];
        $minCount = 9999;

        foreach ($availableCandidates as $emp) {
            $count = $this->appointmentModel->getAppointmentsCountForEmployeeOnDate((int) $emp['id'], $date);
            if ($count < $minCount) {
                $minCount = $count;
                $bestEmp = $emp;
            }
        }

        return $bestEmp;
    }
}
