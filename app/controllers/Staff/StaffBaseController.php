<?php

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Core\View;
use App\Models\Employee;

/**
 * Controller cơ sở cho phân hệ Nhân sự & Kỹ thuật viên (Staff Portal)
 * 
 * Đảm bảo:
 * - Định danh KTV từ Session (employees.user_id = :user_id), tuyệt đối không nhận employee_id từ client.
 * - Kiểm tra hồ sơ nhân viên đang active.
 * - Hỗ trợ Admin truy cập kiểm tra Staff Portal.
 */
abstract class StaffBaseController extends Controller
{
    protected Employee $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new Employee();
    }

    /**
     * Lấy thông tin Kỹ thuật viên gắn liền với tài khoản đang đăng nhập
     * 
     * @return array|null
     */
    protected function getAuthenticatedEmployee(): ?array
    {
        $userId = (int) session_get('user_id');
        $userRole = strtolower((string) session_get('user_role'));

        if (!$userId) {
            return null;
        }

        $employee = $this->employeeModel->findByUserId($userId);

        // Hỗ trợ trường hợp Quản trị viên (admin) đăng nhập vào xem giao diện Staff Portal
        if (!$employee && $userRole === 'admin') {
            $activeList = $this->employeeModel->getAllActive();
            if (!empty($activeList)) {
                $employee = $this->employeeModel->findById((int) $activeList[0]['id']);
            }
        }

        return $employee;
    }

    /**
     * Bắt buộc tài khoản phải có hồ sơ KTV đang hoạt động
     * 
     * @return array|null
     */
    protected function requireActiveEmployee(): ?array
    {
        $employee = $this->getAuthenticatedEmployee();

        if (!$employee || $employee['status'] !== 'active') {
            flash('danger', 'Tài khoản của bạn chưa được liên kết với hồ sơ Kỹ thuật viên đang hoạt động trong hệ thống.');
            if (session_get('user_role') === 'admin') {
                redirect('admin/dashboard');
            } else {
                redirect('account');
            }
            return null;
        }

        return $employee;
    }

    /**
     * Hiển thị trang lỗi 403 Forbidden khi vi phạm quyền hoặc IDOR
     *
     * @param string $message Thông báo lỗi
     */
    protected function renderForbidden(string $message = 'Bạn không có quyền truy cập vào tài nguyên này.'): void
    {
        http_response_code(403);
        View::renderError('403', [
            'title'   => '403 - Quyền Truy Cập Bị Từ Chối',
            'message' => $message
        ], 403);
    }
}
