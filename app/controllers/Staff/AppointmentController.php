<?php

namespace App\Controllers\Staff;

use App\Models\Appointment;
use App\Models\AppointmentService as AppointmentServiceModel;
use App\Services\AppointmentWorkflowService;

/**
 * Controller AppointmentController - Quản lý danh sách & chi tiết lịch hẹn của Kỹ thuật viên
 * 
 * Đảm bảo:
 * - Bảo vệ IDOR tuyệt đối: KTV chỉ xem và thao tác trên lịch hẹn được phân công.
 * - Kiểm tra CSRF cho mọi thao tác POST.
 * - Sử dụng AppointmentWorkflowService để kiểm soát máy trạng thái an toàn.
 */
class AppointmentController extends StaffBaseController
{
    protected Appointment $appointmentModel;
    protected AppointmentServiceModel $appointmentServiceModel;
    protected AppointmentWorkflowService $workflowService;

    public function __construct()
    {
        parent::__construct();
        $this->appointmentModel = new Appointment();
        $this->appointmentServiceModel = new AppointmentServiceModel();
        $this->workflowService = new AppointmentWorkflowService();
    }

    /**
     * Danh sách lịch hẹn được phân công
     * Tuyến đường: GET /staff/appointments
     */
    public function index(): void
    {
        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $employeeId = (int) $employee['id'];

        // Lấy tham số truy vấn
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'status' => trim($_GET['status'] ?? 'all'),
            'date'   => trim($_GET['date'] ?? 'all'),
            'sort'   => trim($_GET['sort'] ?? 'date-asc')
        ];

        // Lấy dữ liệu phân trang
        $appointments = $this->appointmentModel->getByEmployeePaginated($employeeId, $page, $perPage, $filters);
        $totalCount = $this->appointmentModel->getEmployeeTotalCount($employeeId, $filters);
        $totalPages = max(1, (int) ceil($totalCount / $perPage));

        $this->render('staff/appointments/index', [
            'pageTitle'    => 'Lịch Hẹn Của Tôi — Staff Portal | ' . config('app.name', 'TranLoc SPA'),
            'employee'     => $employee,
            'appointments' => $appointments,
            'filters'      => $filters,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'totalCount'   => $totalCount
        ], 'staff');
    }

    /**
     * Chi tiết ca phục vụ / lịch hẹn
     * Tuyến đường: GET /staff/appointments/{id} hoặc /staff/appointments/detail/{id}
     */
    public function detail(string|int $id): void
    {
        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $appointmentId = (int) $id;
        $appointment = $this->appointmentModel->findWithDetails($appointmentId);

        if (!$appointment) {
            flash('danger', 'Lịch hẹn không tồn tại hoặc đã bị xóa.');
            redirect('staff/appointments');
            return;
        }

        // Chống IDOR: Chỉ nhân viên được phân công hoặc Admin mới có quyền xem
        $currentUserRole = strtolower((string) session_get('user_role'));
        if ($currentUserRole !== 'admin' && (int) $appointment['employee_id'] !== (int) $employee['id']) {
            $this->renderForbidden('Bạn không có quyền xem thông tin lịch hẹn này vì không được phân công phụ trách.');
            return;
        }

        // Lấy chi tiết các dịch vụ (Snapshot giá và thời lượng lúc đặt)
        $services = $this->appointmentServiceModel->getByAppointmentId($appointmentId);

        // Lấy danh sách các nút hành động hợp lệ
        $availableActions = $this->workflowService->getAvailableActions($appointment, $currentUserRole);

        $this->render('staff/appointments/detail', [
            'pageTitle'        => 'Chi Tiết Ca Phục Vụ #' . ($appointment['appointment_code'] ?? $id) . ' | ' . config('app.name', 'TranLoc SPA'),
            'employee'         => $employee,
            'appointment'      => $appointment,
            'services'         => $services,
            'availableActions' => $availableActions
        ], 'staff');
    }

    /**
     * Bắt đầu ca phục vụ (confirmed -> in_progress)
     * Tuyến đường: POST /staff/appointments/{id}/start
     */
    public function start(string|int $id): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $appointmentId = (int) $id;
        $role = strtolower((string) session_get('user_role', 'staff'));

        $result = $this->workflowService->startAppointment($appointmentId, (int) $employee['id'], $role);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('staff/appointments/detail/' . $appointmentId);
    }

    /**
     * Hoàn thành ca phục vụ (in_progress -> completed)
     * Tuyến đường: POST /staff/appointments/{id}/complete
     */
    public function complete(string|int $id): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $appointmentId = (int) $id;
        $role = strtolower((string) session_get('user_role', 'staff'));

        $result = $this->workflowService->completeAppointment($appointmentId, (int) $employee['id'], $role);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('staff/appointments/detail/' . $appointmentId);
    }

    /**
     * Đánh dấu khách vắng mặt (confirmed -> no_show)
     * Chỉ được phép sau giờ hẹn tối thiểu 30 phút
     * Tuyến đường: POST /staff/appointments/{id}/no-show
     */
    public function noShow(string|int $id): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $appointmentId = (int) $id;
        $role = strtolower((string) session_get('user_role', 'staff'));

        $result = $this->workflowService->markNoShow($appointmentId, (int) $employee['id'], $role);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('staff/appointments/detail/' . $appointmentId);
    }

    /**
     * Xác nhận lịch hẹn (pending -> confirmed)
     * Chỉ dành cho Quản trị viên/Lễ tân theo RBAC
     * Tuyến đường: POST /staff/appointments/{id}/confirm
     */
    public function confirm(string|int $id): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $appointmentId = (int) $id;
        $userId = (int) session_get('user_id');
        $role = strtolower((string) session_get('user_role', 'staff'));

        $result = $this->workflowService->confirmAppointment($appointmentId, $userId, $role);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('danger', $result['message']);
        }

        redirect('staff/appointments/detail/' . $appointmentId);
    }
}
