<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Employee;
use App\Models\Service;
use App\Services\AppointmentManagementService;

/**
 * Controller AppointmentController - Quản lý toàn bộ lịch hẹn & điều phối KTV phía Admin
 */
class AppointmentController extends Controller
{
    protected AppointmentManagementService $appointmentService;
    protected Employee $employeeModel;
    protected Service $serviceModel;

    public function __construct()
    {
        $this->appointmentService = new AppointmentManagementService();
        $this->employeeModel = new Employee();
        $this->serviceModel = new Service();
    }

    /**
     * Danh sách lịch hẹn / Lịch biểu Calendar
     * Tuyến đường: GET /admin/appointments
     */
    public function index(): void
    {
        $viewMode = trim($_GET['view'] ?? 'table');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        $filters = [
            'search'      => trim($_GET['search'] ?? ''),
            'status'      => trim($_GET['status'] ?? 'all'),
            'employee_id' => trim($_GET['employee_id'] ?? ''),
            'service_id'  => trim($_GET['service_id'] ?? ''),
            'date'        => trim($_GET['date'] ?? 'all'),
            'from_date'   => trim($_GET['from_date'] ?? ''),
            'to_date'     => trim($_GET['to_date'] ?? ''),
            'sort'        => trim($_GET['sort'] ?? 'date-desc')
        ];

        // Dữ liệu bảng lịch hẹn
        $appointments = $this->appointmentService->getPaginatedAppointments($page, $perPage, $filters);
        $totalCount = $this->appointmentService->getTotalCount($filters);
        $totalPages = max(1, (int) ceil($totalCount / $perPage));

        // Danh sách nhân viên & dịch vụ cho dropdown lọc
        $employees = $this->employeeModel->getAllActive();
        $services = $this->serviceModel->getAllActive();

        // Dữ liệu nếu đang ở view Calendar
        $calendarData = null;
        if ($viewMode === 'calendar') {
            $selectedDate = !empty($filters['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['date']) 
                ? $filters['date'] 
                : date('Y-m-d');
            $empIdFilter = !empty($filters['employee_id']) ? (int) $filters['employee_id'] : null;
            $calendarData = $this->appointmentService->getCalendarData($selectedDate, $empIdFilter);
        }

        $this->render('admin/appointments/index', [
            'pageTitle'    => 'Quản Lý Lịch Hẹn & Điều Phối KTV — Admin Portal | ' . config('app.name', 'TranLoc SPA'),
            'viewMode'     => $viewMode,
            'appointments' => $appointments,
            'totalCount'   => $totalCount,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'filters'      => $filters,
            'employees'    => $employees,
            'services'     => $services,
            'calendarData' => $calendarData
        ], 'admin');
    }

    /**
     * Chi tiết lịch hẹn
     * Tuyến đường: GET /admin/appointments/detail/{id} hoặc /admin/appointments/{id}
     */
    public function detail(string|int $id): void
    {
        $appointmentId = (int) $id;
        $appointment = $this->appointmentService->getAppointmentDetail($appointmentId);

        if (!$appointment) {
            flash('danger', 'Không tìm thấy thông tin lịch hẹn hoặc bản ghi đã bị xóa.');
            redirect('admin/appointments');
            return;
        }

        // Danh sách nhân viên active phục vụ điều phối
        $employees = $this->employeeModel->getAllActive();

        $this->render('admin/appointments/detail', [
            'pageTitle'   => 'Chi Tiết Lịch Hẹn #' . ($appointment['appointment_code'] ?? $id) . ' | ' . config('app.name', 'TranLoc SPA'),
            'appointment' => $appointment,
            'employees'   => $employees
        ], 'admin');
    }

    /**
     * Cập nhật trạng thái lịch hẹn
     * Tuyến đường: POST /admin/appointments/{id}/update-status
     */
    public function updateStatus(string|int $id): void
    {
        validate_csrf();

        $appointmentId = (int) $id;
        $targetStatus = trim($_POST['status'] ?? '');
        $reason = trim($_POST['reason'] ?? '');

        $result = $this->appointmentService->updateStatus($appointmentId, $targetStatus, $reason);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('admin/appointments/detail/' . $appointmentId);
    }

    /**
     * Xác nhận lịch hẹn (pending -> confirmed)
     * Tuyến đường: POST /admin/appointments/{id}/confirm
     */
    public function confirm(string|int $id): void
    {
        validate_csrf();

        $appointmentId = (int) $id;
        $result = $this->appointmentService->updateStatus($appointmentId, 'confirmed');

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('admin/appointments/detail/' . $appointmentId);
    }

    /**
     * Hủy lịch hẹn
     * Tuyến đường: POST /admin/appointments/{id}/cancel
     */
    public function cancel(string|int $id): void
    {
        validate_csrf();

        $appointmentId = (int) $id;
        $reason = trim($_POST['cancelled_reason'] ?? 'Quản trị viên hủy ca hẹn');

        $result = $this->appointmentService->updateStatus($appointmentId, 'cancelled', $reason);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('admin/appointments/detail/' . $appointmentId);
    }

    /**
     * Đánh dấu khách vắng mặt (No-show)
     * Tuyến đường: POST /admin/appointments/{id}/no-show
     */
    public function noShow(string|int $id): void
    {
        validate_csrf();

        $appointmentId = (int) $id;
        $result = $this->appointmentService->updateStatus($appointmentId, 'no_show');

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('admin/appointments/detail/' . $appointmentId);
    }

    /**
     * Điều phối / Thay đổi chuyên viên phụ trách
     * Tuyến đường: POST /admin/appointments/{id}/reassign
     */
    public function reassign(string|int $id): void
    {
        validate_csrf();

        $appointmentId = (int) $id;
        $newEmployeeId = (int) ($_POST['new_employee_id'] ?? 0);

        if ($newEmployeeId <= 0) {
            flash('danger', 'Vui lòng chọn một chuyên viên kỹ thuật viên hợp lệ.');
            redirect('admin/appointments/detail/' . $appointmentId);
            return;
        }

        $result = $this->appointmentService->reassignEmployee($appointmentId, $newEmployeeId);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('admin/appointments/detail/' . $appointmentId);
    }
}
