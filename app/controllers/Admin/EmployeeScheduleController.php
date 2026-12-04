<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Services\ScheduleService;

/**
 * Controller EmployeeScheduleController (Admin) - Quản lý Phân ca làm việc tuần KTV
 */
class EmployeeScheduleController extends Controller
{
    protected Employee $employeeModel;
    protected EmployeeSchedule $scheduleModel;
    protected ScheduleService $scheduleService;

    public function __construct()
    {
        parent::__construct();
        $this->employeeModel = new Employee();
        $this->scheduleModel = new EmployeeSchedule();
        $this->scheduleService = new ScheduleService();

        // Bảo vệ đặc quyền Quản trị viên
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();
    }

    /**
     * Bảng ma trận phân ca làm việc tuần toàn cơ sở Spa (Weekly Shift Matrix)
     * Tuyến đường: [GET] /admin/employee-schedules
     */
    public function index(): void
    {
        $matrix = $this->scheduleModel->getAllWeeklyMatrix();
        $employees = $this->employeeModel->getAllActive();

        $this->render('admin/employee_schedules/index', [
            'matrix'    => $matrix,
            'employees' => $employees,
            'title'     => 'Bảng Phân Ca Làm Việc Tuần Spa | ' . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Giao diện chỉnh sửa lịch làm việc 7 ngày của một nhân viên
     * Tuyến đường: [GET] /admin/employees/{id}/schedules
     */
    public function edit(int $id): void
    {
        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            flash('error', 'Hồ sơ nhân viên không tồn tại.');
            redirect('admin/employee-schedules');
            return;
        }

        $schedules = $this->scheduleModel->getByEmployee($id);

        // Chuẩn bị mảng 7 ngày (1..7)
        $daysSchedule = [];
        foreach ($schedules as $sch) {
            $daysSchedule[$sch['day_of_week']] = $sch;
        }

        $this->render('admin/employee_schedules/edit', [
            'employee'     => $employee,
            'daysSchedule' => $daysSchedule,
            'title'        => "Thiết Lập Lịch Ca Tuần: {$employee['full_name']} | " . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Lưu lịch làm việc tuần cho nhân viên
     * Tuyến đường: [POST] /admin/employees/{id}/schedules/update
     */
    public function update(int $id): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã xác thực CSRF không hợp lệ.');
            redirect("admin/employees/{$id}/schedules");
            return;
        }

        $daysData = $_POST['days'] ?? [];
        $result = $this->scheduleService->updateWeeklySchedule($id, $daysData);

        if ($result['success']) {
            flash('success', $result['message']);
            redirect("admin/employees/{$id}");
        } else {
            flash('error', $result['message']);
            session_set('form_errors', $result['errors'] ?? []);
            session_set('old_input', $_POST);
            redirect("admin/employees/{$id}/schedules");
        }
    }

    /**
     * Cập nhật nhanh một ca trực lẻ qua Modal hoặc Ajax
     * Tuyến đường: [POST] /admin/employee-schedules/quick-update
     */
    public function quickUpdate(): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã xác thực CSRF không hợp lệ.');
            redirect('admin/employee-schedules');
            return;
        }

        $employeeId = (int) ($_POST['employee_id'] ?? 0);
        $dayOfWeek = (int) ($_POST['day_of_week'] ?? 1);
        $shiftType = trim($_POST['shift_type'] ?? 'morning');

        // Quy đổi loại ca trực thành giờ
        $startTime = '08:30:00';
        $endTime = '17:30:00';
        $isWorking = true;

        switch ($shiftType) {
            case 'morning': // Ca sáng: 08:30 - 14:30
                $startTime = '08:30:00';
                $endTime = '14:30:00';
                break;
            case 'afternoon': // Ca chiều: 14:30 - 20:30
                $startTime = '14:30:00';
                $endTime = '20:30:00';
                break;
            case 'full_early': // Cả ngày sớm: 08:30 - 17:30
                $startTime = '08:30:00';
                $endTime = '17:30:00';
                break;
            case 'full_late': // Cả ngày muộn: 11:30 - 20:30
                $startTime = '11:30:00';
                $endTime = '20:30:00';
                break;
            case 'custom':
                $startTime = trim($_POST['start_time'] ?? '08:30:00');
                $endTime = trim($_POST['end_time'] ?? '17:30:00');
                break;
            case 'off': // Nghỉ tuần
                $isWorking = false;
                break;
        }

        $result = $this->scheduleService->quickUpdateShift($employeeId, $dayOfWeek, $startTime, $endTime, $isWorking);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('error', $result['message']);
        }

        redirect('admin/employee-schedules');
    }
}
