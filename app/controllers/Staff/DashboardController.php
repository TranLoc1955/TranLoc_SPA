<?php

namespace App\Controllers\Staff;

use App\Models\Appointment;

/**
 * Controller DashboardController - Quản lý Bảng điều khiển ca trực Kỹ thuật viên (Staff Dashboard)
 */
class DashboardController extends StaffBaseController
{
    protected Appointment $appointmentModel;

    public function __construct()
    {
        parent::__construct();
        $this->appointmentModel = new Appointment();
    }

    /**
     * Hiển thị Bảng điều khiển KTV
     * Tuyến đường: GET /staff/dashboard
     */
    public function index(): void
    {
        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $employeeId = (int) $employee['id'];

        // 1. Thống kê KPI thời gian thực
        $stats = $this->appointmentModel->getEmployeeDashboardStats($employeeId);

        // 2. Ca phục vụ tiêu điểm tiếp theo trong ngày (Focal Next Client)
        $focalAppointment = $this->appointmentModel->getEmployeeFocalAppointment($employeeId);

        // 3. Lịch phục vụ hôm nay
        $todayAppointments = $this->appointmentModel->getEmployeeTodayAppointments($employeeId);

        // 4. Lịch hẹn sắp tới trong các ngày tới
        $upcomingAppointments = $this->appointmentModel->getEmployeeUpcomingAppointments($employeeId, 5);

        $this->render('staff/dashboard', [
            'pageTitle'            => 'Staff Portal — Tổng Quan Ca Trực | ' . config('app.name', 'TranLoc SPA'),
            'employee'             => $employee,
            'stats'                => $stats,
            'focalAppointment'     => $focalAppointment,
            'todayAppointments'    => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments
        ], 'staff');
    }
}
