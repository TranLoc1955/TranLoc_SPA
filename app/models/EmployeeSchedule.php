<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model EmployeeSchedule - Quản lý tương tác CSDL bảng `employee_schedules` (Lịch ca làm việc tuần)
 */
class EmployeeSchedule extends Model
{
    protected string $table = 'employee_schedules';

    /**
     * Lấy lịch làm việc 7 ngày trong tuần của nhân viên (sắp xếp 1: Thứ Hai -> 7: Chủ Nhật)
     */
    public function getByEmployee(int $employeeId): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE employee_id = :employee_id 
                ORDER BY day_of_week ASC";

        return $this->fetchAll($sql, ['employee_id' => $employeeId]);
    }

    /**
     * Lấy lịch làm việc của một nhân viên trong ngày cụ thể (1..7)
     */
    public function getByEmployeeAndDay(int $employeeId, int $dayOfWeek): ?array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE employee_id = :employee_id AND day_of_week = :day_of_week 
                LIMIT 1";

        return $this->fetch($sql, [
            'employee_id' => $employeeId,
            'day_of_week' => $dayOfWeek
        ]);
    }

    /**
     * Thêm mới hoặc cập nhật ca làm việc của nhân viên trong ngày cụ thể (ON DUPLICATE KEY UPDATE)
     */
    public function createOrUpdate(int $employeeId, int $dayOfWeek, string $startTime, string $endTime, bool $isWorking): bool
    {
        $sql = "INSERT INTO {$this->table} (
                    employee_id, day_of_week, start_time, end_time, is_working, created_at, updated_at
                ) VALUES (
                    :employee_id, :day_of_week, :start_time, :end_time, :is_working, NOW(), NOW()
                )
                ON DUPLICATE KEY UPDATE
                    start_time = VALUES(start_time),
                    end_time = VALUES(end_time),
                    is_working = VALUES(is_working),
                    updated_at = NOW()";

        return $this->execute($sql, [
            'employee_id' => $employeeId,
            'day_of_week' => $dayOfWeek,
            'start_time'  => $startTime,
            'end_time'    => $endTime,
            'is_working'  => $isWorking ? 1 : 0
        ]);
    }

    /**
     * Khởi tạo lịch tuần mặc định cho nhân viên mới
     * Thứ Hai -> Thứ Bảy: 08:30 - 17:30 (Làm việc)
     * Chủ Nhật: 08:30 - 17:30 (Nghỉ)
     */
    public function initDefaultSchedule(int $employeeId): bool
    {
        $defaultShifts = [
            1 => ['08:30:00', '17:30:00', true],
            2 => ['08:30:00', '17:30:00', true],
            3 => ['08:30:00', '17:30:00', true],
            4 => ['08:30:00', '17:30:00', true],
            5 => ['08:30:00', '17:30:00', true],
            6 => ['08:30:00', '17:30:00', true],
            7 => ['08:30:00', '17:30:00', false],
        ];

        foreach ($defaultShifts as $day => [$start, $end, $working]) {
            $this->createOrUpdate($employeeId, $day, $start, $end, $working);
        }

        return true;
    }

    /**
     * Lấy toàn bộ ma trận lịch làm việc của tất cả nhân viên đang hoạt động
     * Dùng để render giao diện bảng phân ca tuần (Weekly Shift Matrix Grid)
     */
    public function getAllWeeklyMatrix(): array
    {
        // 1. Lấy tất cả nhân viên đang hoạt động hoặc tạm nghỉ
        $sqlEmployees = "SELECT e.*, u.full_name, u.email, u.phone, u.avatar
                         FROM employees e
                         JOIN users u ON e.user_id = u.id
                         WHERE e.status IN ('active', 'on_leave')
                         ORDER BY e.id ASC";
        $employees = $this->fetchAll($sqlEmployees);

        // 2. Lấy toàn bộ bản ghi lịch làm việc
        $sqlSchedules = "SELECT * FROM {$this->table} ORDER BY employee_id ASC, day_of_week ASC";
        $allSchedules = $this->fetchAll($sqlSchedules);

        // Gom nhóm theo employee_id
        $schedulesByEmp = [];
        foreach ($allSchedules as $sch) {
            $schedulesByEmp[$sch['employee_id']][$sch['day_of_week']] = $sch;
        }

        // 3. Kết hợp thành cấu trúc ma trận chuẩn
        $matrix = [];
        foreach ($employees as $emp) {
            $empId = (int) $emp['id'];
            $days = [];

            for ($d = 1; $d <= 7; $d++) {
                $sch = $schedulesByEmp[$empId][$d] ?? null;
                if ($sch) {
                    $days[$d] = [
                        'day_of_week' => $d,
                        'day_name'    => day_of_week_label($d),
                        'start_time'  => $sch['start_time'],
                        'end_time'    => $sch['end_time'],
                        'is_working'  => (bool) $sch['is_working'],
                        'display_time'=> $sch['is_working'] ? (format_time_hi($sch['start_time']) . ' - ' . format_time_hi($sch['end_time'])) : 'Nghỉ tuần'
                    ];
                } else {
                    $days[$d] = [
                        'day_of_week' => $d,
                        'day_name'    => day_of_week_label($d),
                        'start_time'  => '08:30:00',
                        'end_time'    => '17:30:00',
                        'is_working'  => false,
                        'display_time'=> 'Chưa xếp ca'
                    ];
                }
            }

            $matrix[] = [
                'employee'  => $emp,
                'schedules' => $days
            ];
        }

        return $matrix;
    }

    /**
     * Xóa toàn bộ lịch làm việc của một nhân viên
     */
    public function deleteByEmployee(int $employeeId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE employee_id = :employee_id";
        return $this->execute($sql, ['employee_id' => $employeeId]);
    }
}
