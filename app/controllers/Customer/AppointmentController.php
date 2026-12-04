<?php

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Appointment;
use App\Models\AppointmentService as AppointmentServiceModel;
use App\Models\Employee;
use App\Services\AppointmentBookingService;
use App\Core\View;

/**
 * Controller Customer AppointmentController - Lịch sử & Chi tiết lịch hẹn Spa của Khách hàng
 */
class AppointmentController extends Controller
{
    protected Appointment $appointmentModel;
    protected AppointmentServiceModel $appointmentServiceModel;
    protected Employee $employeeModel;
    protected AppointmentBookingService $bookingService;

    public function __construct()
    {
        $this->appointmentModel = new Appointment();
        $this->appointmentServiceModel = new AppointmentServiceModel();
        $this->employeeModel = new Employee();
        $this->bookingService = new AppointmentBookingService();
    }

    /**
     * Danh sách lịch hẹn của khách hàng hiện tại
     * GET /account/appointments
     */
    public function index(): void
    {
        $userId = (int) session_get('user_id');
        $page = max(1, (int) $this->input('page', 1));
        $perPage = 10;

        $filters = [];
        $status = trim((string) $this->input('status', ''));
        if (!empty($status) && in_array($status, ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show'], true)) {
            $filters['status'] = $status;
        }

        $fromDate = trim((string) $this->input('from_date', ''));
        if (!empty($fromDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate)) {
            $filters['from_date'] = $fromDate;
        }

        $toDate = trim((string) $this->input('to_date', ''));
        if (!empty($toDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
            $filters['to_date'] = $toDate;
        }

        $totalItems = $this->appointmentModel->getUserTotalCount($userId, $filters);
        $totalPages = (int) ceil($totalItems / $perPage);
        $appointments = $this->appointmentModel->getByUserPaginated($userId, $page, $perPage, $filters);

        $this->render('customer/appointments/index', [
            'pageTitle'    => 'Lịch Hẹn Của Tôi — ' . config('app.name', 'TranLoc SPA'),
            'appointments' => $appointments,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'totalItems'   => $totalItems,
            'filters'      => [
                'status'    => $status,
                'from_date' => $fromDate,
                'to_date'   => $toDate
            ]
        ], 'main');
    }

    /**
     * Xem chi tiết lịch hẹn (Kiểm tra IDOR & Quyền sở hữu)
     * GET /account/appointments/{id}
     */
    public function show(int $id): void
    {
        $userId = (int) session_get('user_id');
        $appointment = $this->appointmentModel->findById($id);

        if (!$appointment) {
            flash('warning', 'Không tìm thấy lịch hẹn yêu cầu.');
            $this->redirect('account/appointments');
            return;
        }

        // BẢO MẬT CHỐNG IDOR: Chỉ cho phép chủ sở hữu hoặc Quản trị viên/Kỹ thuật viên
        if ((int) $appointment['user_id'] !== $userId && !has_role(['admin', 'staff'])) {
            View::renderError('403', [
                'message' => 'Bạn không có quyền truy cập hoặc xem lịch hẹn của khách hàng khác.'
            ], 403);
            return;
        }

        $services = $this->appointmentServiceModel->getByAppointment($id);
        $employee = $this->employeeModel->findById((int) $appointment['employee_id']);

        // Kiểm tra điều kiện hủy lịch trực tuyến (Trước 2 tiếng và trạng thái hợp lệ)
        $appointmentTs = strtotime("{$appointment['appointment_date']} {$appointment['start_time']}");
        $hoursRemaining = ($appointmentTs - time()) / 3600;
        $canCancel = in_array($appointment['status'], ['pending', 'confirmed'], true) && ($hoursRemaining >= 2.0);

        $this->render('customer/appointments/show', [
            'pageTitle'      => "Chi Tiết Lịch Hẹn #{$appointment['appointment_code']} — " . config('app.name', 'TranLoc SPA'),
            'appointment'    => $appointment,
            'services'       => $services,
            'employee'       => $employee,
            'canCancel'      => $canCancel,
            'hoursRemaining' => round($hoursRemaining, 1)
        ], 'main');
    }

    /**
     * Tiếp nhận yêu cầu hủy lịch hẹn phía khách hàng
     * POST /account/appointments/{id}/cancel
     */
    public function cancel(int $id): void
    {
        if (!$this->isMethod('POST')) {
            $this->redirect("account/appointments/{$id}");
            return;
        }

        if (!verify_csrf_token($this->input('csrf_token'))) {
            flash('warning', 'Mã xác thực bảo mật (CSRF) không hợp lệ hoặc đã hết hạn.');
            $this->redirect("account/appointments/{$id}");
            return;
        }

        $userId = (int) session_get('user_id');
        $reason = trim((string) $this->input('cancellation_reason', 'Khách hàng yêu cầu hủy lịch trên website'));

        $result = $this->bookingService->cancelAppointment($id, $userId, $reason);

        if ($result['success']) {
            flash('success', $result['message']);
        } else {
            flash('warning', $result['message']);
        }

        $this->redirect("account/appointments/{$id}");
    }
}
