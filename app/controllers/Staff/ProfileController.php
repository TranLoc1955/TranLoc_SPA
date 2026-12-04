<?php

namespace App\Controllers\Staff;

use App\Models\EmployeeService as EmployeeServiceModel;
use App\Models\User;
use App\Services\ProfileAvatarService;

/**
 * Controller ProfileController - Quản lý Hồ sơ chuyên viên Kỹ thuật viên (Staff Profile)
 * 
 * Đảm bảo:
 * - Nhân viên chỉ có thể cập nhật thông tin cá nhân được phép (Số điện thoại, Giới thiệu bio, Ảnh đại diện).
 * - Tuyệt đối khóa không cho cập nhật: Mã nhân viên, Vai trò, Chức danh, Trạng thái hoạt động, Đánh giá rating, Lịch làm việc và Danh mục dịch vụ.
 */
class ProfileController extends StaffBaseController
{
    protected User $userModel;
    protected EmployeeServiceModel $employeeServiceModel;
    protected ProfileAvatarService $avatarService;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
        $this->employeeServiceModel = new EmployeeServiceModel();
        $this->avatarService = new ProfileAvatarService();
    }

    /**
     * Xem hồ sơ chuyên viên
     * Tuyến đường: GET /staff/profile
     */
    public function index(): void
    {
        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $userId = (int) session_get('user_id');
        $user = $this->userModel->findById($userId);
        $employeeId = (int) $employee['id'];

        // Lấy danh sách dịch vụ chuyên môn được phân công
        $assignedServices = $this->employeeServiceModel->getServicesByEmployee($employeeId);

        $this->render('staff/profile/index', [
            'pageTitle'        => 'Hồ Sơ Chuyên Viên — Staff Portal | ' . config('app.name', 'TranLoc SPA'),
            'employee'         => $employee,
            'user'             => $user,
            'assignedServices' => $assignedServices
        ], 'staff');
    }

    /**
     * Cập nhật thông tin cá nhân được phép (Số điện thoại, Giới thiệu)
     * Tuyến đường: POST /staff/profile/update
     */
    public function update(): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $userId = (int) session_get('user_id');
        $employeeId = (int) $employee['id'];

        $phone = trim($_POST['phone'] ?? '');
        $bio = trim($_POST['bio'] ?? '');

        // 1. Kiểm tra định dạng số điện thoại nếu có
        if (!empty($phone)) {
            if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
                flash('danger', 'Số điện thoại không đúng định dạng (yêu cầu 10 - 11 chữ số).');
                redirect('staff/profile');
                return;
            }

            // Kiểm tra trùng lặp số điện thoại với người khác
            if ($this->userModel->phoneExists($phone, $userId)) {
                flash('danger', 'Số điện thoại này đã được sử dụng bởi một tài khoản khác.');
                redirect('staff/profile');
                return;
            }
        }

        // 2. Cập nhật số điện thoại vào bảng `users`
        $this->userModel->updateUser($userId, [
            'phone' => !empty($phone) ? $phone : null
        ]);

        // 3. Cập nhật tiểu sử giới thiệu vào bảng `employees`
        $this->employeeModel->update($employeeId, [
            'bio' => $bio
        ]);

        // 4. Hỗ trợ thay thế ảnh đại diện nếu gửi kèm tệp trong form cập nhật hồ sơ
        $avatarFile = $_FILES['avatar_file'] ?? null;
        if ($avatarFile && !empty($avatarFile['name']) && ($avatarFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $avatarRes = $this->avatarService->updateAvatar($userId, $avatarFile);
            if (!$avatarRes['success']) {
                flash('danger', $avatarRes['message']);
                redirect('staff/profile');
                return;
            }
        }

        flash('success', 'Thông tin hồ sơ chuyên viên đã được cập nhật thành công.');
        redirect('staff/profile');
    }

    /**
     * Cập nhật riêng ảnh đại diện KTV (/staff/profile/avatar)
     */
    public function updateAvatar(): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $userId = (int) session_get('user_id');
        $result = $this->avatarService->updateAvatar($userId, $_FILES['avatar_file'] ?? null);
        flash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('staff/profile');
    }

    /**
     * Khôi phục ảnh đại diện mặc định KTV (/staff/profile/avatar/remove)
     */
    public function removeAvatar(): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $userId = (int) session_get('user_id');
        $result = $this->avatarService->removeAvatar($userId);
        flash($result['success'] ? 'success' : 'danger', $result['message']);
        redirect('staff/profile');
    }

    /**
     * Đổi mật khẩu tài khoản KTV
     * Tuyến đường: POST /staff/profile/change-password
     */
    public function changePassword(): void
    {
        validate_csrf();

        $employee = $this->requireActiveEmployee();
        if (!$employee) {
            return;
        }

        $userId = (int) session_get('user_id');
        $user = $this->userModel->findById($userId);

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        // Kiểm tra mật khẩu hiện tại
        if (!password_verify($currentPassword, $user['password_hash'] ?? '')) {
            flash('danger', 'Mật khẩu hiện tại không chính xác.');
            redirect('staff/profile');
            return;
        }

        // Kiểm tra độ dài mật khẩu mới
        if (mb_strlen($newPassword) < 6) {
            flash('danger', 'Mật khẩu mới phải có độ dài tối thiểu 6 ký tự.');
            redirect('staff/profile');
            return;
        }

        // Kiểm tra xác nhận mật khẩu
        if ($newPassword !== $confirmPassword) {
            flash('danger', 'Xác nhận mật khẩu mới không trùng khớp.');
            redirect('staff/profile');
            return;
        }

        // Cập nhật mật khẩu băm mới
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->userModel->updatePassword($userId, $newHash);

        flash('success', 'Đổi mật khẩu thành công! Vui lòng ghi nhớ mật khẩu mới.');
        redirect('staff/profile');
    }
}
