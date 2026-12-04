<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\Employee;
use App\Models\EmployeeTimeOff;
use App\Services\TimeOffService;

/**
 * Controller EmployeeTimeOffController (Admin) - Quản lý Ngày nghỉ phép KTV
 */
class EmployeeTimeOffController extends Controller
{
    protected Employee $employeeModel;
    protected EmployeeTimeOff $timeOffModel;
    protected TimeOffService $timeOffService;

    public function __construct()
    {
        parent::__construct();
        $this->employeeModel = new Employee();
        $this->timeOffModel = new EmployeeTimeOff();
        $this->timeOffService = new TimeOffService();

        // Bảo vệ đặc quyền Quản trị viên
        $authMiddleware = new AuthMiddleware();
        $authMiddleware->handle();

        $roleMiddleware = new RoleMiddleware('admin');
        $roleMiddleware->handle();
    }

    /**
     * Danh sách ngày nghỉ của nhân viên
     * Tuyến đường: [GET] /admin/employee-time-off
     */
    public function index(): void
    {
        $filters = [
            'employee_id' => trim($_GET['employee_id'] ?? ''),
            'status'      => trim($_GET['status'] ?? ''),
            'from_date'   => trim($_GET['from_date'] ?? ''),
            'to_date'     => trim($_GET['to_date'] ?? '')
        ];

        $timeOffList = $this->timeOffModel->getAllWithFilters($filters);
        $employees = $this->employeeModel->getAllActive();

        $this->render('admin/employee_time_off/index', [
            'timeOffList' => $timeOffList,
            'employees'   => $employees,
            'filters'     => $filters,
            'title'       => 'Quản Lý Ngày Nghỉ Phép Kỹ Thuật Viên | ' . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Form thêm ngày nghỉ mới
     * Tuyến đường: [GET] /admin/employee-time-off/create
     */
    public function create(): void
    {
        $employees = $this->employeeModel->getAllActive();
        $selectedEmpId = (int) ($_GET['employee_id'] ?? 0);

        $this->render('admin/employee_time_off/create', [
            'employees'     => $employees,
            'selectedEmpId' => $selectedEmpId,
            'title'         => 'Đăng Ký Ngày Nghỉ Phép Mới | ' . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Xử lý lưu ngày nghỉ
     * Tuyến đường: [POST] /admin/employee-time-off
     */
    public function store(): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã xác thực CSRF không hợp lệ.');
            redirect('admin/employee-time-off/create');
            return;
        }

        $adminUserId = (int) session_get('user_id');
        $result = $this->timeOffService->create($_POST, $adminUserId);

        if ($result['success']) {
            flash('success', $result['message']);

            // Nếu có cảnh báo xung đột lịch hẹn
            if (!empty($result['has_conflict_warning'])) {
                flash('warning', $result['warning_message']);
            }

            redirect('admin/employee-time-off');
        } else {
            flash('error', $result['message']);
            session_set('form_errors', $result['errors'] ?? []);
            session_set('old_input', $_POST);
            redirect('admin/employee-time-off/create');
        }
    }

    /**
     * Form chỉnh sửa ngày nghỉ
     * Tuyến đường: [GET] /admin/employee-time-off/{id}/edit
     */
    public function edit(int $id): void
    {
        $timeOff = $this->timeOffModel->findById($id);
        if (!$timeOff) {
            flash('error', 'Không tìm thấy thông tin ngày nghỉ.');
            redirect('admin/employee-time-off');
            return;
        }

        $employees = $this->employeeModel->getAllActive();

        $this->render('admin/employee_time_off/edit', [
            'timeOff'   => $timeOff,
            'employees' => $employees,
            'title'     => 'Chỉnh Sửa Ngày Nghỉ Phép | ' . config('app.name', 'TranLoc SPA')
        ], 'admin');
    }

    /**
     * Xử lý cập nhật ngày nghỉ
     * Tuyến đường: [POST] /admin/employee-time-off/{id}
     */
    public function update(int $id): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã xác thực CSRF không hợp lệ.');
            redirect("admin/employee-time-off/{$id}/edit");
            return;
        }

        $adminUserId = (int) session_get('user_id');
        $result = $this->timeOffService->update($id, $_POST, $adminUserId);

        if ($result['success']) {
            flash('success', $result['message']);

            if (!empty($result['has_conflict_warning'])) {
                flash('warning', $result['warning_message']);
            }

            redirect('admin/employee-time-off');
        } else {
            flash('error', $result['message']);
            session_set('form_errors', $result['errors'] ?? []);
            session_set('old_input', $_POST);
            redirect("admin/employee-time-off/{$id}/edit");
        }
    }

    /**
     * Hủy bỏ đơn ngày nghỉ
     * Tuyến đường: [POST] /admin/employee-time-off/{id}/cancel
     */
    public function cancel(int $id): void
    {
        if (!verify_csrf_token()) {
            flash('error', 'Mã xác thực CSRF không hợp lệ.');
            redirect('admin/employee-time-off');
            return;
        }

        $adminUserId = (int) session_get('user_id');
        $result = $this->timeOffService->cancel($id, $adminUserId);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('error', $result['message']);
        }

        redirect('admin/employee-time-off');
    }
}
