<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Employee;
use App\Models\EmployeeSchedule;

/**
 * Service ScheduleService - Quản lý nghiệp vụ Lịch làm việc ca tuần của KTV
 */
class ScheduleService
{
    protected Employee $employeeModel;
    protected EmployeeSchedule $scheduleModel;

    public function __construct()
    {
        $this->employeeModel = new Employee();
        $this->scheduleModel = new EmployeeSchedule();
    }

    /**
     * Cập nhật toàn bộ lịch tuần 7 ngày của một nhân viên
     */
    public function updateWeeklySchedule(int $employeeId, array $daysData): array
    {
        $employee = $this->employeeModel->findById($employeeId);
        if (!$employee) {
            return [
                'success' => false,
                'message' => 'Nhân viên không tồn tại trong hệ thống.'
            ];
        }

        $errors = [];
        $cleanedDays = [];

        for ($day = 1; $day <= 7; $day++) {
            $dayData = $daysData[$day] ?? null;
            if (!$dayData) {
                continue;
            }

            $isWorking = !empty($dayData['is_working']);
            $startTime = trim($dayData['start_time'] ?? '08:30');
            $endTime = trim($dayData['end_time'] ?? '17:30');

            // Đảm bảo định dạng HH:MM:SS
            if (strlen($startTime) === 5) $startTime .= ':00';
            if (strlen($endTime) === 5) $endTime .= ':00';

            if ($isWorking) {
                // Kiểm tra tính hợp lệ của giờ
                $startTs = strtotime($startTime);
                $endTs = strtotime($endTime);

                if (!$startTs || !$endTs) {
                    $errors["day_{$day}"] = "Định dạng thời gian không hợp lệ vào " . day_of_week_label($day) . ".";
                } elseif ($endTs <= $startTs) {
                    $errors["day_{$day}"] = "Giờ kết thúc (" . substr($endTime, 0, 5) . ") phải sau giờ bắt đầu (" . substr($startTime, 0, 5) . ") vào " . day_of_week_label($day) . ".";
                }
            }

            $cleanedDays[$day] = [
                'day_of_week' => $day,
                'start_time'  => $startTime,
                'end_time'    => $endTime,
                'is_working'  => $isWorking
            ];
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Lịch làm việc có lỗi thời gian. Vui lòng kiểm tra lại.',
                'errors'  => $errors
            ];
        }

        // Lưu vào CSDL
        $db = Database::getInstance();
        $inTransaction = $db->inTransaction();
        if (!$inTransaction) {
            $db->beginTransaction();
        }

        try {
            foreach ($cleanedDays as $day => $info) {
                $this->scheduleModel->createOrUpdate(
                    $employeeId,
                    $day,
                    $info['start_time'],
                    $info['end_time'],
                    $info['is_working']
                );
            }

            if (!$inTransaction) {
                $db->commit();
            }

            return [
                'success' => true,
                'message' => "Đã lưu thành công lịch làm việc tuần cho nhân viên [{$employee['full_name']}]."
            ];
        } catch (\Throwable $e) {
            if (!$inTransaction && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("[ScheduleService::updateWeeklySchedule] Lỗi: " . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Lỗi hệ thống khi lưu lịch làm việc: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cập nhật nhanh một ca trực lẻ trong ngày cho nhân viên
     */
    public function quickUpdateShift(int $employeeId, int $dayOfWeek, string $startTime, string $endTime, bool $isWorking): array
    {
        $employee = $this->employeeModel->findById($employeeId);
        if (!$employee) {
            return ['success' => false, 'message' => 'Nhân viên không tồn tại.'];
        }

        if ($dayOfWeek < 1 || $dayOfWeek > 7) {
            return ['success' => false, 'message' => 'Ngày trong tuần không hợp lệ (1-7).'];
        }

        if (strlen($startTime) === 5) $startTime .= ':00';
        if (strlen($endTime) === 5) $endTime .= ':00';

        if ($isWorking) {
            $startTs = strtotime($startTime);
            $endTs = strtotime($endTime);

            if (!$startTs || !$endTs) {
                return ['success' => false, 'message' => 'Định dạng giờ không hợp lệ.'];
            }
            if ($endTs <= $startTs) {
                return [
                    'success' => false,
                    'message' => "Giờ kết thúc (" . substr($endTime, 0, 5) . ") phải sau giờ bắt đầu (" . substr($startTime, 0, 5) . ")."
                ];
            }
        }

        $ok = $this->scheduleModel->createOrUpdate($employeeId, $dayOfWeek, $startTime, $endTime, $isWorking);
        if ($ok) {
            $dayName = day_of_week_label($dayOfWeek);
            $statusText = $isWorking ? (substr($startTime, 0, 5) . ' - ' . substr($endTime, 0, 5)) : 'Nghỉ tuần';
            return [
                'success' => true,
                'message' => "Đã cập nhật ca trực {$dayName} cho [{$employee['full_name']}]: {$statusText}."
            ];
        }

        return ['success' => false, 'message' => 'Lỗi khi lưu ca làm việc.'];
    }
}
