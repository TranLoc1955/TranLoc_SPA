<?php

namespace App\Controllers\Staff;

use App\Models\Appointment;
use App\Models\EmployeeSchedule;
use App\Models\EmployeeTimeOff;

/**
 * Controller ScheduleController - Quản lý xem lịch làm việc cá nhân của Kỹ thuật viên (Staff Schedule)
 * 
 * Đảm bảo:
 * - KTV chỉ xem lịch làm việc, ca trực, ngày nghỉ và lịch hẹn của chính mình.
 * - Hoàn toàn Read-only: Không có hành vi chỉnh sửa hoặc thêm lịch (quyền thuộc Admin).
 */
class ScheduleController extends StaffBaseController
{
    protected EmployeeSchedule $scheduleModel;
    protected EmployeeTimeOff $timeOffModel;
    protected Appointment $appointmentModel;

    public function __construct()
    {
        parent::__construct();
        $this->scheduleModel = new EmployeeSchedule();
        $this->timeOffModel = new EmployeeTimeOff();
        $this->appointmentModel = new Appointment();
    }

    /**
     * Hiển thị Lịch làm việc tuần & ca trực cá nhân
     * Tuyến đường: GET /staff/schedule
     */
    public function index(): void
    {
        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $employeeId = (int) $employee['id'];

        // Tính toán tuần làm việc (Mặc định là tuần hiện tại, có thể xem tuần trước/sau)
        $weekOffset = (int) ($_GET['week_offset'] ?? 0);
        $baseTimestamp = time() + ($weekOffset * 7 * 86400);

        // Ngày Thứ Hai đầu tuần
        $dayOfWeek = (int) date('N', $baseTimestamp); // 1 (Mon) - 7 (Sun)
        $mondayTimestamp = $baseTimestamp - (($dayOfWeek - 1) * 86400);
        $sundayTimestamp = $mondayTimestamp + (6 * 86400);

        $startDate = date('Y-m-d', $mondayTimestamp);
        $endDate = date('Y-m-d', $sundayTimestamp);

        // 1. Lịch ca trực cố định trong tuần (day_of_week: 1..7)
        $schedules = $this->scheduleModel->getByEmployee($employeeId);
        $scheduleByDay = [];
        foreach ($schedules as $sched) {
            $scheduleByDay[(int) $sched['day_of_week']] = $sched;
        }

        // 2. Danh sách ngày nghỉ phép được duyệt
        $timeOffs = $this->timeOffModel->getByEmployee($employeeId);

        // 3. Danh sách cuộc hẹn thực tế trong tuần này
        $appointments = $this->appointmentModel->getEmployeeAppointmentsBetweenDates($employeeId, $startDate, $endDate);

        // Nhóm cuộc hẹn theo từng ngày
        $appointmentsByDate = [];
        foreach ($appointments as $apt) {
            $d = $apt['appointment_date'];
            if (!isset($appointmentsByDate[$d])) {
                $appointmentsByDate[$d] = [];
            }
            $appointmentsByDate[$d][] = $apt;
        }

        $this->render('staff/schedule/index', [
            'pageTitle'          => 'Lịch Làm Việc & Ca Trực — Staff Portal | ' . config('app.name', 'TranLoc SPA'),
            'employee'           => $employee,
            'scheduleByDay'      => $scheduleByDay,
            'timeOffs'           => $timeOffs,
            'appointmentsByDate' => $appointmentsByDate,
            'startDate'          => $startDate,
            'endDate'            => $endDate,
            'weekOffset'         => $weekOffset,
            'mondayTimestamp'    => $mondayTimestamp
        ], 'staff');
    }
}
